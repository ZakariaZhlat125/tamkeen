<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The technical support, academic integrity and e-learning policy pages were
 * pasted from Word: mixed fonts/sizes/colors, numbering typed by hand and
 * typos. Replace them with clean semantic HTML (headings, paragraphs, lists)
 * that the shared page stylesheet (other_pages.blade.php) styles consistently.
 */
return new class extends Migration
{
    public function up()
    {
        foreach ($this->pages() as $link => $contents) {
            $page = DB::table('pages')->where('link', $link)->first();

            if (empty($page)) {
                continue;
            }

            foreach ($contents as $locale => $content) {
                DB::table('page_translations')
                    ->where('page_id', $page->id)
                    ->where('locale', $locale)
                    ->update(['content' => $content]);
            }
        }
    }

    public function down()
    {
        // Content-only change; the previous Word-pasted markup is not restored.
    }

    private function pages()
    {
        return [
            '/support-policy' => [
                'ar' => $this->supportAr(),
                'en' => $this->supportEn(),
            ],
            '/nazaha-policy' => [
                'ar' => $this->integrityAr(),
                'en' => $this->integrityEn(),
            ],
            '/elearning' => [
                'ar' => $this->elearningAr(),
                'en' => $this->elearningEn(),
            ],
        ];
    }

    private function supportAr()
    {
        return <<<'HTML'
<h2>سياسات وآليات طلب الحصول على الدعم</h2>

<h3>واجبات المستفيد</h3>
<ol>
<li>توضيح المشكلة بالتفصيل لممثل الدعم الفني والتعليمي من خلال القنوات المتاحة.</li>
<li>الالتزام بآداب الحوار.</li>
<li>الاحترام وعدم الإساءة.</li>
<li>عدم الخوض في مناقشات سياسية أو دينية.</li>
<li>إرفاق الأدلة المتاحة عن المشكلة إن وجدت.</li>
</ol>

<h3>واجبات ممثل الدعم الأكاديمي أو الفني</h3>
<ol>
<li>الرد على استفسارات المستفيدين بمهنية خلال المدة المتوقعة لكل قناة.</li>
<li>الالتزام بآداب الحوار.</li>
<li>الاحترام وعدم الإساءة.</li>
<li>عدم الخوض في مناقشات سياسية أو دينية.</li>
</ol>

<h2>آلية طلب الدعم</h2>
<p>عند حدوث أي مشكلة لمستخدمي نظام التعليم الإلكتروني، عليهم استخدام أي قناة متاحة للتواصل مع فريق الإشراف الأكاديمي أو الفني، وشرح المشكلة وتقديم الأدلة والشواهد إن وجدت، وانتظار الاستجابة خلال يوم عمل، مع مراعاة التواصل في الأوقات المناسبة.</p>
<p>عند عدم وجود أي استجابة من فريق الدعم بعد مضي يوم عمل، يجب التواصل مع مدير النظام عبر البريد الإلكتروني: <a href="mailto:info@tamkeen-training.com">info@tamkeen-training.com</a></p>
HTML;
    }

    private function supportEn()
    {
        return <<<'HTML'
<h2>Policies and Mechanisms for Seeking Support</h2>

<h3>User Responsibilities</h3>
<ol>
<li>Clearly explain the problem to the technical and educational support representative through the available channels.</li>
<li>Adhere to conversational etiquette.</li>
<li>Show respect and refrain from any form of misconduct.</li>
<li>Avoid engaging in political or religious discussions.</li>
<li>Provide any available evidence related to the problem.</li>
</ol>

<h3>Technical or Academic Support Representative Responsibilities</h3>
<ol>
<li>Respond professionally to user inquiries within the expected timeframe for each channel.</li>
<li>Adhere to conversational etiquette.</li>
<li>Show respect and refrain from any form of misconduct.</li>
<li>Avoid engaging in political or religious discussions.</li>
</ol>

<h2>Support Request Procedure</h2>
<p>If users of the e-learning system face any issue, they should use any available channel to contact the academic or technical support team, clearly explain the problem, provide evidence or documentation if available, and await a response within one working day, taking care to communicate at appropriate times.</p>
<p>If there is no response from the support team after one working day, users must contact the system administrator by email: <a href="mailto:info@tamkeen-training.com">info@tamkeen-training.com</a></p>
HTML;
    }

    private function integrityAr()
    {
        return <<<'HTML'
<h2>ميثاق النزاهة الأكاديمية في بيئة التدريب الإلكتروني</h2>
<p>يرتكز التدريب في تمكين ضمن بيئة التدريب الإلكتروني على سياسة القيم الأكاديمية والصدق والأمانة، ولا بد للمتدربين والمدربين من تعزيز هذه القيم بحيث تنعكس على السلوكيات والأخلاقيات في بيئة التدريب وأثناء انعقاد الاختبارات؛ فلا يُسمح للمتدربين بالغش أو انتحال الهوية أو أي انتهاك للنزاهة الأكاديمية في بيئة التدريب الإلكتروني.</p>

<h2>تقنيات منع الغش وانتحال الهوية</h2>
<p>أثناء انعقاد الاختبار لا يُسمح للمتدربين بالتواصل مع بعضهم البعض، ولا يُسمح لهم بالاحتفاظ بكتب أو أوراق، أو الرجوع إلى أي كتب أو أوراق، أو الاطلاع على أي مصادر معلومات سواء كانت ورقية أو إلكترونية، دون إذن صريح من المدرب.</p>

<h3>الأعمال المكتوبة</h3>
<p>إن تقديم أي عمل مكتوب هو من مسؤولية المتدرب، ويجب على المتدربين تقديم عملهم بشكل شخصي في الوقت المحدد إلى مدرب الدورة أو إلى مساعده الذي ينوب عنه.</p>
<p>ولا يُسمح بالتعاون في أعمال الدورة التدريبية أو في إنجاز المهام إلا بإذن صريح من المدرب. ويجب على المتدربين التعرف على جميع الأنظمة المعنية بالدورة التدريبية، وأن يستشيروا مدرب الدورة والمستشارين فيما يتعلق بإعداد الواجبات وتقديمها (الأعمال الورقية أو البحثية).</p>

<h3>أعمال أخرى</h3>
<ol>
<li>المتدربون الذين يبيعون المحاضرات أو المذكرات أو الأوراق أو الأعمال البحثية خلال تسجيلهم في المركز التدريبي، أو الذين يقبلون مقابلاً مادياً نظير ما يقومون به من أعمال للغير، دون الحصول على موافقة خطية مسبقة من مدير المركز التدريبي، سيخضعون لإجراءات تأديبية.</li>
<li>المتدربون الذين يقدمون نماذج أو التماسات بمعلومات مزورة أو توقيعات مزورة أو مضللة سيخضعون لإجراءات تأديبية.</li>
<li>تُصمَّم الاختبارات بحيث تغطي كافة محاور الدورة التدريبية ومخرجاتها، وتعتمد بشكل أساسي على فهم المتدرب للدورة ومدى استيعابه لمخرجات التدريب.</li>
<li>التركيز على المشاريع والاختبارات الشفوية في التقييم.</li>
<li>قد يُطلب من المتدرب في بعض الحالات تشغيل الكاميرا الخاصة به للتحقق من هويته، وقد يُطلب منه تمرير الكاميرا في أنحاء مكان تواجده للتأكد من عدم وجود أي أشخاص أو مواد مساندة.</li>
<li>منع لبس السماعات.</li>
<li>التوعية الشاملة للمتدربين والمدربين بأنظمة ضبط حالات الغش وانتحال الهوية وعقوباتها.</li>
<li>استخدام تقنية تمنع فتح أي برامج أخرى على سطح المكتب أثناء إجراء الاختبار، وتمنع نسخ الاختبار.</li>
<li>عرض تعليمات إجراء الاختبار أمام المتدرب، مع أنظمة وقوانين وعقوبات الغش وانتحال الهوية أثناء الاختبار.</li>
</ol>

<h2>المخالفات</h2>
<ol>
<li>انتحال صفة شخص آخر للتقدم بدلاً منه لدخول الاختبار.</li>
<li>التأثير سلباً على سير الاختبار، سواء كان الهدف منه الغش في الاختبار أو لأي سبب آخر.</li>
<li>الإساءة تجاه أي من الزملاء أو المشرفين على الاختبار.</li>
<li>الغش أو محاولة الغش في الاختبار، مثل التواصل بين المتدربين، أو الاحتفاظ بكتب أو أوراق، أو الرجوع إلى أي كتب أو أوراق، أو الاطلاع على أي مصادر معلومات ورقية أو إلكترونية دون إذن صريح من المدرب.</li>
<li>مخالفة تعليمات الاختبار أو المشرف على الاختبار، مثل رفض فتح الكاميرا، أو عدم التوقف عن سلوك مخالف بعد تنبيه المشرف على الاختبار.</li>
</ol>

<h2>العقوبات</h2>
<p>في حال ارتكاب أي مخالفة لقواعد الاختبار تُوقَّع على المخالف إحدى العقوبات التالية:</p>
<ol>
<li>الحرمان من دخول الاختبار.</li>
<li>رسوب المتدرب في الاختبار.</li>
<li>إلغاء نتائج المتقدم في الاختبارات السابقة.</li>
<li>حرمان المتدرب من دخول الاختبارات.</li>
</ol>

<h2>إجراءات التحقيق في المخالفات</h2>
<p>في حال التأكد من المخالفة تُتَّبع الإجراءات التالية:</p>
<ol>
<li>يحرر المشرف على الاختبارات محضر إثبات حالة يبين فيه كافة التفاصيل، ويطلب من المخالف وشهود الواقعة كتابة إفاداتهم والتوقيع على المحضر ليُرفع إلى لجنة الاختبارات.</li>
<li>يتولى المشرفون على الاختبارات رفع المحضر وإفادة رئيس لجنة الاختبارات.</li>
<li>تحقق لجنة الاختبارات في المخالفة وترفع توصياتها إلى رئيس لجنة الاختبارات بشأن مدى ثبوت المخالفة.</li>
<li>في حال ثبوت المخالفة، ترفع لجنة الاختبارات ما توصلت إليه وتوصياتها، مقرونة بإثباتات الحالة، إلى رئيس لجنة الاختبارات.</li>
<li>يُصدر رئيس لجنة الاختبارات العقوبة المناسبة، ويُخطَر من صدرت بحقه العقوبة بالمخالفة المرتكبة والعقوبة الصادرة بحقه.</li>
<li>تتم كافة إجراءات التحقيق خلال خمسة أيام عمل.</li>
</ol>
HTML;
    }

    private function integrityEn()
    {
        return <<<'HTML'
<h2>Academic Integrity Charter in the E-Learning Environment</h2>
<p>Training at Tamkeen in the e-learning environment is based on a policy of academic values, honesty and integrity. Trainees and trainers must uphold these values and reflect them in their behavior and ethics during training and exams. Cheating, identity fraud or any other violation of academic integrity in the e-learning environment is strictly prohibited.</p>

<h2>Cheating and Identity Fraud Prevention Techniques</h2>
<p>During exams, trainees are not allowed to communicate with each other. They may not keep books or papers, refer to any books or papers, or consult any information sources, whether paper or electronic, without explicit permission from the trainer.</p>

<h3>Written Assignments</h3>
<p>The submission of any written assignment is the responsibility of the trainee. Trainees must submit their work personally, on time, to the course trainer or the trainer's designated assistant.</p>
<p>Collaboration on course assignments or tasks is not allowed without explicit permission from the trainer. Trainees should familiarize themselves with all relevant course regulations and consult their course trainer and advisors regarding the preparation and submission of assignments (papers or research).</p>

<h3>Other Actions</h3>
<ol>
<li>Trainees who sell lectures, notes, papers or research during their enrollment, or who accept payment for work done for others, without prior written approval from the training center's director, will face disciplinary action.</li>
<li>Trainees who submit forms or petitions with falsified information, or forged or misleading signatures, will face disciplinary action.</li>
<li>Tests are designed to cover all topics and outcomes of the course and primarily assess the trainee's understanding of the course and the training outcomes.</li>
<li>Projects and oral tests are emphasized in the evaluation process.</li>
<li>In some cases, trainees may be asked to turn on their camera to verify their identity, and to pan it around their surroundings to confirm that no other people or supporting materials are present.</li>
<li>Wearing headphones is prohibited.</li>
<li>Trainees and trainers receive comprehensive awareness of the regulations and penalties for cheating and identity fraud.</li>
<li>Technology is used to prevent opening any other programs during the test and to prevent copying the test.</li>
<li>Test instructions, together with the rules and penalties for cheating and identity fraud, are displayed to the trainee during the test.</li>
</ol>

<h2>Violations</h2>
<ol>
<li>Impersonating someone else to take the test on their behalf.</li>
<li>Negatively affecting the conduct of the test, whether to cheat or for any other reason.</li>
<li>Disrespect towards colleagues or test supervisors.</li>
<li>Cheating or attempting to cheat on the test (e.g. communicating with other trainees, keeping books or papers, referring to any books or papers, or consulting any paper or electronic information sources without explicit permission from the trainer).</li>
<li>Violating the test instructions or the test supervisor's directions, such as refusing to turn on the camera or not stopping a prohibited behavior after being warned by the test supervisor.</li>
</ol>

<h2>Penalties</h2>
<p>If any test rule is violated, one of the following penalties is imposed on the violator:</p>
<ol>
<li>Being barred from entering the test.</li>
<li>Failing the test.</li>
<li>Cancellation of previous test results.</li>
<li>Being barred from taking tests.</li>
</ol>

<h2>Investigation Procedures for Violations</h2>
<p>If a violation is confirmed, the following procedures are followed:</p>
<ol>
<li>The test supervisor prepares an incident report with all the details, and the violator and witnesses are asked to write and sign their statements so they can be submitted to the test committee.</li>
<li>The test supervisors submit the report and inform the Chairman of the Test Committee.</li>
<li>The test committee investigates the violation and submits its recommendations on whether the violation is proven to the Chairman of the Test Committee.</li>
<li>If the violation is proven, the test committee submits its findings and recommendations, together with the evidence, to the Chairman of the Test Committee.</li>
<li>The Chairman of the Test Committee issues the appropriate penalty, and the violator is notified of the violation committed and the penalty issued.</li>
<li>All investigation procedures are completed within five working days.</li>
</ol>
HTML;
    }

    private function elearningAr()
    {
        return <<<'HTML'
<h2>سياسة التواصل</h2>
<p>تهدف سياسة التواصل إلى توضيح الشفافية في كل عملية تواصل يجريها المركز، بما يضمن نزاهة التواصل الرسمي وتفادي التواصل غير الرسمي أو التواصل عبر أشخاص لا ينتمون إلى المنشأة رسمياً؛ لذا وجب توضيح أنواع التواصل الداخلي والخارجي المتبعة مع جميع الأطراف ذوي العلاقة. <a href="/ar/pages/communication-policy">للمزيد اضغط هنا</a></p>

<h2>سياسة الإجابة على الاستفسارات</h2>
<p>يعتني تمكين للتدريب باستفسارات المتدربين، ويحدد سياسات معينة للإجابة عليها. <a href="/ar/pages/answering-policy">للمزيد اضغط هنا</a></p>

<h2>دليل المعارف والمهارات والكفايات</h2>
<p>لكي يتمكن المتدرب من المشاركة الفعالة واجتياز مقررات التعليم والتدريب بنمط التدريب الإلكتروني، ولكي يتمكن المدرب من التدريب بالنمط الإلكتروني، يجب إتقان بعض المهارات والكفايات والمعارف المهمة. <a href="/ar/pages/knowledge-policy">للمزيد اضغط هنا</a></p>

<h2>الدليل الإرشادي للمدرب</h2>
<p>توفر منصة تمكين مرونة وسهولة في التعامل مع أقسام المنصة المختلفة، بما في ذلك حساب المدرب. <a href="https://www.ejaabi.com/public/uploads/main/files/%D8%A7%D9%84%D8%AF%D9%84%D9%8A%D9%84%20%D8%A7%D9%84%D8%A7%D8%B1%D8%B4%D8%A7%D8%AF%D9%8A%20%D9%84%D9%84%D9%85%D8%AF%D8%B1%D8%A8.pdf" target="_blank" rel="noopener">للاطلاع على الدليل الإرشادي للمدرب اضغط هنا</a></p>

<h2>الدليل الإرشادي للمتدرب</h2>
<p>مرونة وسهولة في التعامل مع منصة تمكين بأقسامها المختلفة، بما في ذلك حساب المتدرب والبرامج ونقطة البداية لكل برنامج وتفاصيله ومحاوره. <a href="https://www.ejaabi.com/public/uploads/main/files/%D8%A7%D9%84%D8%AF%D9%84%D9%8A%D9%84%20%D8%A7%D9%84%D8%A7%D8%B1%D8%B4%D8%A7%D8%AF%D9%8A%20%D9%84%D9%84%D9%85%D8%AA%D8%AF%D8%B1%D8%A8.pdf" target="_blank" rel="noopener">للاطلاع اضغط هنا</a></p>

<h2>التقنيات التي يحتاجها المتدرب والمدرب</h2>
<p>من أهم التقنيات المستخدمة في التدريب بالنمط الإلكتروني المتزامن برنامج زووم (Zoom). <a href="https://www.ejaabi.com/public/uploads/main/files/1705577458.pdf" target="_blank" rel="noopener">للاطلاع على الدليل الإرشادي للاستخدام اضغط هنا</a></p>

<h2>دليل تعريف الأقسام الأساسية للمقررات الإلكترونية</h2>
<p>توفر منصة تمكين مرونة وسهولة في التعامل مع الأقسام الأساسية للمقرر الإلكتروني والمعلومات الخاصة به. <a href="https://www.ejaabi.com/public/uploads/main/files/%D8%AF%D9%84%D9%8A%D9%84%20%D8%AA%D8%B9%D8%B1%D9%8A%D9%81%20%D8%A7%D9%84%D8%A3%D9%82%D8%B3%D8%A7%D9%85%20%D8%A7%D9%84%D8%A3%D8%B3%D8%A7%D8%B3%D9%8A%D8%A9%20%D9%84%D9%84%D9%85%D9%82%D8%B1%D8%B1%D8%A7%D8%AA%20%D8%A7%D9%84%D8%A5%D9%84%D9%83%D8%AA%D8%B1%D9%88%D9%86%D9%8A%D8%A9.pdf" target="_blank" rel="noopener">للاطلاع على دليل الأقسام الأساسية اضغط هنا</a></p>
HTML;
    }

    private function elearningEn()
    {
        return <<<'HTML'
<h2>Communication Policy</h2>
<p>The communication policy aims to ensure transparency in every communication carried out by the center, to protect the integrity of official communication and to avoid unofficial communication or communication through people who do not officially belong to the organization. It therefore defines the types of internal and external communication used with all relevant parties. <a href="/en/pages/communication-policy">Read more</a></p>

<h2>Inquiry Response Policy</h2>
<p>Tamkeen for Training takes care of trainees' inquiries and sets specific policies for answering them. <a href="/en/pages/answering-policy">Read more</a></p>

<h2>Knowledge, Skills and Competencies Guide</h2>
<p>For trainees to participate effectively and pass e-learning courses, and for trainers to deliver training online, certain skills, competencies and knowledge must be mastered. <a href="/en/pages/knowledge-policy">Read more</a></p>

<h2>Trainer's Guide</h2>
<p>The Tamkeen platform makes it easy and flexible to work with the platform's various sections, including the trainer's account. <a href="https://www.ejaabi.com/public/uploads/main/files/%D8%A7%D9%84%D8%AF%D9%84%D9%8A%D9%84%20%D8%A7%D9%84%D8%A7%D8%B1%D8%B4%D8%A7%D8%AF%D9%8A%20%D9%84%D9%84%D9%85%D8%AF%D8%B1%D8%A8.pdf" target="_blank" rel="noopener">View the trainer's guide</a></p>

<h2>Trainee's Guide</h2>
<p>Easy and flexible use of the Tamkeen platform and its various sections, including the trainee's account, the programs, the starting point of each program, and its details and topics. <a href="https://www.ejaabi.com/public/uploads/main/files/%D8%A7%D9%84%D8%AF%D9%84%D9%8A%D9%84%20%D8%A7%D9%84%D8%A7%D8%B1%D8%B4%D8%A7%D8%AF%D9%8A%20%D9%84%D9%84%D9%85%D8%AA%D8%AF%D8%B1%D8%A8.pdf" target="_blank" rel="noopener">View the trainee's guide</a></p>

<h2>Technologies Needed by Trainees and Trainers</h2>
<p>Zoom is one of the most important tools used in synchronous online training. <a href="https://www.ejaabi.com/public/uploads/main/files/1705577458.pdf" target="_blank" rel="noopener">View the user guide</a></p>

<h2>Guide to the Main Sections of Online Courses</h2>
<p>The Tamkeen platform makes it easy and flexible to work with the main sections of an online course and its information. <a href="https://www.ejaabi.com/public/uploads/main/files/%D8%AF%D9%84%D9%8A%D9%84%20%D8%AA%D8%B9%D8%B1%D9%8A%D9%81%20%D8%A7%D9%84%D8%A3%D9%82%D8%B3%D8%A7%D9%85%20%D8%A7%D9%84%D8%A3%D8%B3%D8%A7%D8%B3%D9%8A%D8%A9%20%D9%84%D9%84%D9%85%D9%82%D8%B1%D8%B1%D8%A7%D8%AA%20%D8%A7%D9%84%D8%A5%D9%84%D9%83%D8%AA%D8%B1%D9%88%D9%86%D9%8A%D8%A9.pdf" target="_blank" rel="noopener">View the guide to the main sections</a></p>
HTML;
    }
};
