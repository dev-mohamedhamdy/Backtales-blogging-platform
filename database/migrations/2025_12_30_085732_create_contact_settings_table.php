<?php

use App\Models\Dashboard\Settings\ContactSetting;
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
        Schema::create('contact_settings', function (Blueprint $table) {
            $table->id();
            $table->string('map_path', 1000)->nullable();
            $table->longText('contact_text');
        });
        
        // Seed default ContactSetting record if it does not exist
        ContactSetting::firstOrCreate([
            'id' => 1   
        ],[
            'map_path' => null,
            "contact_text" => [
                'en' => '<h3><strong style="color: rgb(25, 26, 31); background-color: rgb(255, 255, 255);" class="ql-size-large">Advertise / Sponsorships</strong></h3><p><span style="color: rgb(89, 93, 105); background-color: rgb(255, 255, 255);">Contact us directly related Advertisement</span></p><p><span style="color: rgb(89, 93, 105); background-color: rgb(255, 255, 255);">2492 Centennial NW, Acworth, GA, 30102</span></p><p><span style="color: rgb(89, 93, 105); background-color: rgb(255, 255, 255);">Call:&nbsp;</span><u style="color: inherit; background-color: rgb(255, 255, 255);"><a href="#" rel="noopener noreferrer" target="_blank">(678) 324-1251 (Toll-free)</a></u></p><p><span style="color: rgb(89, 93, 105); background-color: rgb(255, 255, 255);">Email:&nbsp;</span><u style="color: inherit; background-color: rgb(255, 255, 255);"><a href="#" rel="noopener noreferrer" target="_blank">advertise@example.com</a></u></p><p><span style="color: rgb(89, 93, 105); background-color: rgb(255, 255, 255);">Support time: Monday to Saturday</span></p><p><span style="color: rgb(89, 93, 105); background-color: rgb(255, 255, 255);">9:30 am to 6:00 pm</span></p><p><br></p><p><br></p><h3><strong style="color: rgb(25, 26, 31); background-color: rgb(255, 255, 255);" class="ql-size-large">Contact Information</strong></h3><p><span style="color: rgb(89, 93, 105); background-color: rgb(255, 255, 255);">Get in touch with us to see how we can help you with your query</span></p><p><span style="color: rgb(89, 93, 105); background-color: rgb(255, 255, 255);">750 Sing Sing Rd, Horseheads, NY, 14845</span></p><p><span style="color: rgb(89, 93, 105); background-color: rgb(255, 255, 255);">Call:&nbsp;</span><u style="color: inherit; background-color: rgb(255, 255, 255);"><a href="#" rel="noopener noreferrer" target="_blank">469-537-2410 (Toll-free)</a></u></p><p><span style="color: rgb(89, 93, 105); background-color: rgb(255, 255, 255);">Email:&nbsp;</span><u style="color: inherit; background-color: rgb(255, 255, 255);"><a href="#" rel="noopener noreferrer" target="_blank">contact@example.com</a></u></p><p><span style="color: rgb(89, 93, 105); background-color: rgb(255, 255, 255);">Support time: Monday to Saturday</span></p><p><span style="color: rgb(89, 93, 105); background-color: rgb(255, 255, 255);">9:00 am to 5:30 pm</span></p><p><br></p>',
                'ar' => '<p class="ql-align-right ql-direction-rtl"><br></p><p class="ql-align-right ql-direction-rtl"><strong class="ql-size-large">الإعلان / الرعاية</strong></p><p class="ql-align-right ql-direction-rtl">تواصل معنا مباشرةً بخصوص الإعلان</p><p class="ql-align-right ql-direction-rtl">2492 سينتينيال شمال غرب، أكورث، جورجيا، 30102</p><p class="ql-align-right ql-direction-rtl">للاتصال: (678) 324-1251 (رقم مجاني)</p><p class="ql-align-right ql-direction-rtl">البريد الإلكتروني: advertise@example.com</p><p class="ql-align-right ql-direction-rtl">وقت الدعم: من الاثنين إلى السبت</p><p class="ql-align-right ql-direction-rtl">من 9:30 صباحًا إلى 6:00 مساءً</p><p class="ql-align-right ql-direction-rtl"> </p><p class="ql-align-right ql-direction-rtl"><br></p><p class="ql-align-right ql-direction-rtl"><strong class="ql-size-large">معلومات الاتصال</strong></p><p class="ql-align-right ql-direction-rtl">تواصل معنا لمعرفة كيف يمكننا مساعدتك في استفسارك</p><p class="ql-align-right ql-direction-rtl">750 سينغ سينغ رود، هورس هيدز، نيويورك، 14845</p><p class="ql-align-right ql-direction-rtl">للاتصال: 469-537-2410 (رقم مجاني)</p><p class="ql-align-right ql-direction-rtl">البريد الإلكتروني: contact@example.com</p><p class="ql-align-right ql-direction-rtl">وقت الدعم: من الاثنين إلى السبت</p><p class="ql-align-right ql-direction-rtl">من 9:00 صباحًا إلى 5:30 مساءً</p><p><br></p><p class="ql-align-right"><br></p>',
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_settings');
    }
};
