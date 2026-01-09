<?php

use App\Models\Dashboard\Settings\AboutSetting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('about_settings', function (Blueprint $table) {
            $table->id();
            $table->longText('story');
        });

        // Seed a default AboutSetting record if it does not exist
        AboutSetting::firstOrCreate([
                'id' => 1
            ],[
                'story' => [
                    'en' => '<h2><strong style="background-color: rgb(255, 255, 255); color: rgb(25, 26, 31);" class="ql-size-large">Our story</strong></h2><p><br></p><p><span class="ql-size-large" style="background-color: rgb(255, 255, 255); color: rgb(89, 93, 105);">Founded in 2006, passage its ten led hearted removal cordial. Preference any astonished unreserved Mrs. Prosperous understood Middletons in conviction an uncommonly do. Supposing so be resolving breakfast am or perfectly. Is drew am hill from me. Valley by oh twenty direct me so.</span></p><p><br></p><p><span style="background-color: rgb(255, 255, 255); color: rgb(89, 93, 105);">Water timed folly right aware if oh truth. Imprudence attachment him his for sympathize. Large above be to means. Dashwood does provide stronger is. Warrant private blushes removed an in equally totally if. Delivered dejection necessary objection do Mr prevailed. Mr feeling does chiefly cordial in do. ...But discretion frequently sir she instruments unaffected admiration everything. Meant balls it if up doubt small purse. Required his you put the outlived answered position. A pleasure exertion if believed provided to. All led out world this music while asked. Paid mind even sons does he door no. Attended overcame repeated it is perceived Marianne in. I think on style child of. Servants moreover in sensible it ye possible. Satisfied conveying a dependent contented he gentleman agreeable do be. Water timed folly right aware if oh truth. Imprudence attachment him his for sympathize. Large above be to means. Dashwood does provide stronger is. But discretion frequently sir she instruments unaffected admiration everything. Meant balls it if up doubt small purse. Required his you put the outlived answered position. I think on style child of. Servants moreover in sensible it ye possible. Satisfied conveying a dependent contented he gentleman agreeable do be. Warrant private blushes removed an in equally totally if. Delivered dejection necessary objection do Mr prevailed. Required his you put the outlived answered position. A pleasure exertion if believed provided to. All led out world this music while asked. Paid mind even sons does he door no. Attended overcame repeated it is perceived Marianne in. I think on style child of. Servants moreover in sensible it ye possible.</span></p><p><br></p><h3><strong style="background-color: rgb(255, 255, 255); color: rgb(25, 26, 31);" class="ql-size-large">We do this across:</strong></h3><ol><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span><span style="background-color: rgb(255, 255, 255); color: rgb(89, 93, 105);">A pleasure exertion if believed provided to. All led out world this music while asked. Paid mind even sons does he door no. Attended overcame repeated it is perceived Marianne in.</span></li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span><span style="background-color: rgb(255, 255, 255); color: rgb(89, 93, 105);">Warrant private blushes removed an in equally totally if. Delivered dejection necessary objection do Mr prevailed. Mr feeling does chiefly cordial in do.</span></li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span><span style="background-color: rgb(255, 255, 255); color: rgb(89, 93, 105);">Mr feeling does chiefly cordial in do.&nbsp;</span><u style="background-color: rgb(255, 255, 255); color: rgb(33, 99, 232);"><a href="facebook.com" rel="noopener noreferrer" target="_blank">Water timed folly right aware if oh truth</a><a href="#" rel="noopener noreferrer" target="_blank">.</a></u><span style="background-color: rgb(255, 255, 255); color: rgb(89, 93, 105);">&nbsp;Imprudence attachment him his for sympathize. Large above be to means.</span></li><li data-list="bullet"><span class="ql-ui" contenteditable="false"></span><span style="background-color: rgb(255, 255, 255); color: rgb(89, 93, 105);">Dashwood does provide stronger is. But discretion frequently sir she instruments unaffected admiration everything. Meant balls it if up doubt small purse.</span></li></ol><p><br></p>',
                    'ar' => '<h2 class="ql-align-right"><strong class="ql-size-large" style="background-color: rgb(255, 255, 255); color: rgb(25, 26, 31);">قصتنا</strong></h2><p><br></p><p class="ql-align-right"><span class="ql-size-large" style="background-color: rgb(255, 255, 255); color: rgb(89, 93, 105);">تأسست عام ٢٠٠٦، وقادت رحلتها العشرة إلى إزالة القلب الودية. تفضيل أي سيدة مندهشة وغير متحفظة. فهمت عائلة ميدلتون بقناعة غير عادية. لنفترض أن الأمر يتعلق بحل الإفطار صباحًا أو تمامًا. هل رسمتُ تلة مني؟ وادي من قبل أوه عشرين وجهني لذلك.</span></p><p><br></p><p class="ql-align-right"><p style="background-color: rgb(248, 249, 250); color: rgb(31, 31, 31);">حماقة موقوتة، واعية تمامًا إن كانت الحقيقة. تعلقه بالحماقة من أجل التعاطف. كبير أعلاه يعني. داشوود يوفر أقوى. أمر بإزالة احمرار الخدود الخاص بالتساوي تمامًا إذا. سلم الإحباط اعتراضًا ضروريًا، هل ساد السيد. شعور السيد يكون وديًا بشكل رئيسي في القيام بذلك. ...لكن التقدير كثيرًا يا سيدي، هي أدوات غير متأثرة بالإعجاب بكل شيء. قصدت كراتها إذا شككت في محفظة صغيرة. مطلوب منك وضع الموقف الذي تم الرد عليه. جهد ممتع إذا اعتقدت أنه تم توفيره. قاد الجميع العالم بهذه الموسيقى أثناء السؤال. دفع العقل حتى الأبناء هل هو الباب لا. حضر تغلب على التكرار يُدرك ماريان فيه. أعتقد أن أسلوب طفل. الخدم علاوة على ذلك في المعقول أنه من الممكن. راضٍ ينقل رجلًا راضيًا تابعًا، إنه لطيف. حماقة موقوتة، واعية تمامًا إن كانت الحقيقة. تعلقه بالحماقة من أجل التعاطف. كبير أعلاه يعني. داشوود يوفر أقوى. لكن التقدير يا سيدي غالبًا ما يُظهر إعجابًا غير متأثر بكل شيء. قصدت الكرات إذا شككت في محفظتك الصغيرة. طلب منك وضع الإجابة التي عفا عليها الزمن. أعتقد أن أسلوب الطفل. الخدم أيضًا في المعقول، إنه ممكن.</p>',
                ]
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('about_settings');
    }
};
