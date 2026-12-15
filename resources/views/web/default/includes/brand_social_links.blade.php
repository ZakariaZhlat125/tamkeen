@php
    $brandSocialIcons = ['x' => 'twitter', 'in' => 'linkedin', 'ig' => 'instagram', 'fb' => 'facebook', 'snap' => 'snapchat'];
    $brandSocialNames = ['x' => 'X', 'in' => 'LinkedIn', 'ig' => 'Instagram', 'fb' => 'Facebook', 'snap' => 'Snapchat'];
    $brandSocials = array_filter(config('brand.socials'), fn ($url) => is_string($url) && str_starts_with($url, 'https://'));
@endphp
@if($brandSocials)
    <div class="footer-social my-3">
        <ul class="d-flex social-icon social-icon-border-none text-22">
            @foreach($brandSocials as $network => $url)
                <li>
                    <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ $brandSocialNames[$network] }}">
                        <i class="fab fa-{{ $brandSocialIcons[$network] }}" aria-hidden="true"></i>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
@endif
