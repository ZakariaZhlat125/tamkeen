<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * "سياسة الحضور الافتراضي" was pasted from Word: mixed fonts, sizes, colors and
 * paragraphs wrapped in <h2>, so the page looked inconsistent. Replace it with
 * clean semantic HTML that the shared page stylesheet (other_pages.blade.php) styles.
 */
return new class extends Migration
{
    private $link = '/syas-alhdor-alaftrady';

    public function up()
    {
        $page = DB::table('pages')->where('link', $this->link)->first();

        if (empty($page)) {
            return;
        }

        foreach ($this->contents() as $locale => $content) {
            DB::table('page_translations')
                ->where('page_id', $page->id)
                ->where('locale', $locale)
                ->update(['content' => $content]);
        }
    }

    public function down()
    {
        // Content-only change; the previous Word-pasted markup is not restored.
    }

    private function contents()
    {
        $ar = <<<'HTML'
<h2>التعليم الإلكتروني</h2>
<p>أصبح التعليم الإلكتروني نمطاً راسخاً من أنماط التعليم، يقوم على استعمال الأجهزة التقنية مثل الحاسوب اللوحي، ووسائطه المتعددة من صورة وصوت ورسوم وأشكال وجداول، ويُعرف أيضاً بأنه التعليم عبر شبكة الإنترنت. ويُعد التعليم الإلكتروني طريقة مبتكرة وفعالة لتعليم المتدربين في حال استعماله بطريقة صحيحة، كمفهوم تعليمي جديد يستعمل وسائل تكنولوجيا المعلومات والاتصالات.</p>
<p>ويصنّف كثير من الباحثين التعليم الإلكتروني على أنه أكثر فاعلية من التعليم الحضوري (التقليدي)؛ لقدرته على تحسين أداء المتدربين وزيادة فاعليتهم نحو التعلم وتعزيز النجاح في المجال الرقمي التكنولوجي. وفي هذا النمط من التدريب تُعرض الدورات التدريبية عبر شبكة الإنترنت للمتدرب على شكل فيديو تعليمي وصور وملفات مطبوعة بالحاسوب وغيرها من الوسائل؛ لذلك يُعد التعليم الإلكتروني ثورة حديثة في مجال طرائق التدريس وأساليبه.</p>
<p>إن طبيعة التعليم الإلكتروني تعتمد على إيصال المعلومات والدورات التدريبية إلكترونياً أو افتراضياً، إذ تُستخدم الوسائط الإلكترونية في الاتصال واستقبال البيانات واكتساب المهارات والتفاعل بين المركز والمتدرب، وبين المدرب والمتدرب أيضاً. ولا يستلزم هذا النمط من التدريب وجود قاعات تدريبية ومبانٍ تعليمية، بل يلغي أغلب المكونات المادية للتدريب، ويمكن أن نصفه بأنه تدريب افتراضي بوسائله التعليمية وواقعي بنتائجه.</p>

<h2>أهم مميزات التعليم الإلكتروني</h2>
<ol>
<li>تسهيل عملية التدريب والتعلم الحضورية وتعزيزها، عبر قيام المدربين في المركز التدريبي بإعطاء دورات تدريبية بمساعدة الشبكة العنكبوتية.</li>
<li>مساعدة المتدرب على التعلم إلكترونياً في أي مكان وأي زمان.</li>
<li>تعليم أعداد كبيرة من المتدربين دون قيود المكان أو الزمان.</li>
<li>المساعدة في مراعاة الفروق الفردية بين المتدربين نتيجة لتحقيق التعلم الذاتي.</li>
<li>تبادل المهارات والخبرات بين المؤسسات التدريبية.</li>
<li>سهولة وسرعة تحديث البيانات والمعلومات الخاصة بالمحتوى التدريبي.</li>
<li>التقييم الفوري والسريع، والاطلاع على النتائج، وتقديم التغذية الراجعة للمتدربين.</li>
<li>سهولة الوصول إلى المعلومات والبيانات التعليمية، والاطلاع على تجارب الآخرين إلكترونياً لتقليل الوقت والجهد والتكلفة.</li>
</ol>

<h2>أنماط التعليم الإلكتروني</h2>
<h3>1. التعليم الإلكتروني المتزامن</h3>
<p>نمط من أنماط التدريب يجتمع فيه المدرب والمتدرب في آنٍ واحد، ويكون بينهما اتصال متزامن بالنص أو الصورة والصوت.</p>
<h3>2. التعليم الإلكتروني غير المتزامن</h3>
<p>شكل من أشكال التدريب لا يشترط وجود المدرب والمتدرب في آنٍ واحد؛ إذ يضع المدرب الدورة التدريبية على الموقع الإلكتروني، ويصل إليها المتدرب متى شاء باتباع إرشادات المركز.</p>
<h3>3. التعليم المدمج</h3>
<p>نمط يجمع بين التدريب المتزامن وغير المتزامن، وتُستخدم فيه وسائل اتصال متعددة، مثل الإلقاء المباشر للدورة في قاعة المركز التعليمي، والتواصل عبر شبكة الإنترنت، والتعلم الشخصي أو الذاتي.</p>

<h2>سياسة الحضور الافتراضي في تمكين</h2>
<p>إن سياسة التعليم الإلكتروني المتزامن وغير المتزامن في مركز تمكين تعتبر الحضور الافتراضي لمختلف فعاليات التدريب عن بُعد، باستعمال مختلف الأدوات التكنولوجية التي توفرها منصتنا للتعليم الإلكتروني، معادلاً للحضور الاعتيادي التقليدي من حيث الاجتياز والمدة وعدد الساعات والمسمى الأكاديمي.</p>
HTML;

        $en = <<<'HTML'
<h2>E-Learning</h2>
<p>E-learning has become a well-established form of education, relying on the use of technological devices such as tablets and various media types including images, audio, graphics, and charts. It is also known as internet-based learning. E-learning is considered an innovative and effective method of training learners when used correctly, as a new educational concept utilizing information technology and communication tools.</p>
<p>Many researchers classify e-learning as more effective than traditional classroom education due to its ability to improve learners' performance and enhance their effectiveness in digital-technological domains. In this training style, courses are presented online to learners in the form of instructional videos, images, computer-printed files, and other means. Therefore, e-learning represents a modern revolution in teaching methods and approaches.</p>
<p>The nature of e-learning depends on the electronic or virtual delivery of information and training courses, using electronic media for communication, data reception, skill acquisition, and interaction between the center and the trainee, as well as between the trainer and the trainee. This training style does not require training halls or educational buildings. It eliminates most of the physical components of training and can be described as virtual in its educational means and real in its outcomes.</p>

<h2>Key Advantages of E-Learning</h2>
<ol>
<li>Facilitates and enhances in-person training by allowing trainers in the training center to deliver courses with the help of the internet.</li>
<li>Helps learners study electronically anywhere and anytime.</li>
<li>Educates a large number of learners without the restrictions of place or time.</li>
<li>Helps account for individual differences among learners by enabling self-learning.</li>
<li>Facilitates the exchange of skills and experiences between training institutions.</li>
<li>Makes updating the data and information of the training content easy and fast.</li>
<li>Provides instant assessment, quick access to results, and feedback to learners.</li>
<li>Offers easy access to information and educational data, and the ability to review others' experiences electronically to reduce time, effort, and cost.</li>
</ol>

<h2>E-Learning Styles</h2>
<h3>1. Synchronous E-Learning</h3>
<p>A style where the trainer and the learner meet at the same time, communicating synchronously through text, images, and sound.</p>
<h3>2. Asynchronous E-Learning</h3>
<p>A form of training that does not require the trainer and the learner to be present at the same time. The trainer places the course on the website, and the learner can access it whenever they want by following the center's instructions.</p>
<h3>3. Blended Learning</h3>
<p>A style that combines synchronous and asynchronous training, using multiple communication methods such as live lectures in the training center, online communication, and personal or self-learning.</p>

<h2>Virtual Attendance Policy at Tamkeen</h2>
<p>The synchronous and asynchronous e-learning policy at Tamkeen considers virtual attendance of the various remote training activities, using the technological tools provided by our e-learning platform, equivalent to traditional in-person attendance in terms of passing, duration, number of hours, and academic designation.</p>
HTML;

        return ['ar' => $ar, 'en' => $en];
    }
};
