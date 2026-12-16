<?php

namespace App\Console\Commands;

use App\Models\Setting;
use App\Support\TamkeenBrand;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RebrandTamkeenContent extends Command
{
    protected $signature = 'tamkeen:rebrand-content {--apply : Save the changes} {--database= : Confirm the target database name when applying}';

    protected $description = 'Preview or replace the old brand in public website content';

    private const CONTENT = [
        'pages' => ['title', 'content', 'seo_description'],
        'page_translations' => ['title', 'content', 'seo_description'],
        'slider_translations' => ['title', 'description', 'sub_title', 'button1_title', 'button2_title', 'button1_link', 'button2_link'],
        'blog_translations' => ['title', 'description', 'content', 'seo_description'],
        'webinar_translations' => ['title', 'description', 'details', 'seo_description'],
        'webinar_extra_descriptions' => ['title', 'value', 'description'],
        'certificate_template_translations' => ['title', 'body', 'elements'],
        'branch_showcase_items' => ['title', 'description', 'link'],
        'maincategories' => ['title', 'description'],
    ];

    public function handle(): int
    {
        $database = DB::connection()->getDatabaseName();
        $apply = (bool) $this->option('apply');
        $this->info(($apply ? 'Apply' : 'Preview') . ' on database ' . $database);

        if ($apply && ($this->option('database') !== $database || $database === 'ejaabi_ejabie')) {
            $this->error('Confirm the destination Tamkeen database with --database.');

            return self::FAILURE;
        }

        if (Schema::hasTable('settings') && Schema::hasTable('setting_translations')) {
            $settings = DB::table('settings')->whereIn('name', [
                Setting::$generalName, Setting::$seoMetasName, Setting::$homeHeroName,
                Setting::$homeHeroName2, Setting::$contactPageName, Setting::$themeColorsName,
                Setting::$footerName, Setting::$pageBackgroundName, Setting::$mobileAppSettingsName,
            ])->pluck('name', 'id');

            $changes = $this->rebrandTable('setting_translations', ['value'], $apply, $settings);
            $this->line('setting_translations: ' . $changes);

            if ($apply && $changes) {
                foreach ($settings->unique() as $name) {
                    Cache::forget('settings.' . $name);
                }
                Cache::forget('settings.getDefaultLocale');
            }
        }

        foreach (self::CONTENT as $table => $columns) {
            if (Schema::hasTable($table)) {
                $this->line($table . ': ' . $this->rebrandTable($table, $columns, $apply));
            }
        }

        return self::SUCCESS;
    }

    private function rebrandTable(string $table, array $columns, bool $apply, ?Collection $settings = null): int
    {
        $available = Schema::getColumnListing($table);
        $columns = array_values(array_intersect($columns, $available));
        if (!$columns || !in_array('id', $available, true)) {
            return 0;
        }

        $query = DB::table($table)->select(array_merge(['id'], $columns));
        if ($settings !== null) {
            $query->addSelect('setting_id', 'locale')->whereIn('setting_id', $settings->keys());
        }

        $count = 0;
        $query->chunkById(200, function (Collection $rows) use ($table, $columns, $apply, $settings, &$count): void {
            foreach ($rows as $row) {
                $changes = [];
                foreach ($columns as $column) {
                    $original = $row->{$column};
                    if (!is_string($original) || $original === '') {
                        continue;
                    }

                    $new = $this->rebrandValue($original, $settings?->get($row->setting_id ?? null), $row->locale ?? 'ar');
                    if ($new !== $original) {
                        $changes[$column] = $new;
                    }
                }

                if ($changes) {
                    if ($apply) {
                        $update = DB::table($table)->where('id', $row->id);
                        foreach (array_keys($changes) as $column) {
                            $update->where($column, $row->{$column});
                        }
                        $count += $update->update($changes);
                    } else {
                        $count++;
                    }
                }
            }
        });

        return $count;
    }

    private function rebrandValue(string $value, ?string $setting, string $locale): string
    {
        if ($setting === Setting::$mobileAppSettingsName) {
            $settings = json_decode($value, true);
            if (is_array($settings)) {
                $updated = TamkeenBrand::mobileAppSettings($settings);

                return $updated === $settings
                    ? $value
                    : json_encode($updated, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
            }
        }

        $decoded = json_decode($value);
        if (!is_array($decoded) && !is_object($decoded)) {
            return TamkeenBrand::content($value);
        }

        $before = json_encode($decoded, JSON_THROW_ON_ERROR);
        $updated = $this->walk($decoded);
        if (is_object($updated) && $setting === Setting::$generalName) {
            $updated->site_name = trans('brand.full_name', [], $locale);
            $updated->site_email = config('brand.email');
            $updated->logo = $updated->footer_logo = $updated->fav_icon = config('brand.mark');
            if (config('brand.phone')) {
                $updated->site_phone = config('brand.phone');
            }
        }
        if (is_object($updated) && $setting === Setting::$themeColorsName) {
            $updated = (object) array_replace((array) $updated, config('brand.colors'));
        }

        return json_encode($updated, JSON_THROW_ON_ERROR) === $before
            ? $value
            : json_encode($updated, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }

    private function walk(mixed $value): mixed
    {
        if (is_string($value)) {
            return TamkeenBrand::content($value);
        }
        if (is_array($value)) {
            return array_map([$this, 'walk'], $value);
        }
        if (is_object($value)) {
            foreach ($value as $key => $child) {
                $value->{$key} = $this->walk($child);
            }
        }

        return $value;
    }
}
