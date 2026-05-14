<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_responses', function (Blueprint $table) {
            $table->id();
            $table->string('keywords'); // comma-separated keywords
            $table->text('response');
            $table->boolean('needs_admin')->default(false);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Insert default responses
        DB::table('ai_responses')->insert([
            [
                'keywords' => 'السعر,الأسعار,سعر,بكام,بتكلفة,كام',
                'response' => 'الاشتراك في Zeus Gym يبدأ من 300 جنيه شهرياً للباقة الأساسية. فيه باقات تانية حسب احتياجاتك زي الباقة الاحترافية وال Premium. ممكن تشوف كل الخطط من صفحة خطط الاشتراكات.',
                'needs_admin' => false,
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'keywords' => 'خطة,باقة,اشتراك,خطط,باقات',
                'response' => 'عندنا عدة باقات: أساسية، احترافية، و Premium. كل باقة فيها مزايا مختلفة تشمل عدد جلسات، تدريب شخصي، فصول جماعية، ووصول للسبا.',
                'needs_admin' => false,
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'keywords' => 'تسجيل,اشتراك جديد,عضو جديد,انضم',
                'response' => 'للتسجيل في Zeus Gym، تقدر تروح لصفحة التسجيل وتملأ البيانات المطلوبة. بعد كده هتستني موافقة الإدارة على طلبك.',
                'needs_admin' => false,
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'keywords' => 'مواعيد,وقت,دوام,شغالين,مفتوح',
                'response' => 'الجيم مفتوح يومياً من 6 صباحاً لـ 12 منتصف الليل. يوم الجمعة من 2 ظهراً لـ 12 منتصف الليل.',
                'needs_admin' => false,
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'keywords' => 'مدرب,مدربة,trainer,كوتش,تدريب شخصي',
                'response' => 'عندنا فريق من المدربين المحترفين في كل التخصصات. تقدر تحجز جلسة تدريب شخصي مع أي مدرب حسب تخصصه.',
                'needs_admin' => false,
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'keywords' => 'حضور,دخول,كارت,card,بصمة,دخول',
                'response' => 'الدخول للجيم عن طريق كارت العضوية أو البصمة أو بصمة الوجه. كل عضو بياخد كارت خاص بيه عند التسجيل.',
                'needs_admin' => false,
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'keywords' => 'دفع,الدفع,فلوس,payment,مدفوعات,فاتورة',
                'response' => 'تقدر تدفع عن طريق: تحويل بنكي، إنستا باي، فودافون كاش، أو كاش في الاستقبال.',
                'needs_admin' => false,
                'sort_order' => 7,
                'is_active' => true,
            ],
            [
                'keywords' => 'إلغاء,الغاء,إلغاء اشتراك,الغاء العضوية,إلغاء العضوية',
                'response' => 'لو عايز تلغي الاشتراك، من فضلك تواصل مع الإدارة عشان نراجع حالتك ونساعدك.',
                'needs_admin' => true,
                'sort_order' => 8,
                'is_active' => true,
            ],
            [
                'keywords' => 'مشكلة,مشكله,شكوى,شكوي,مشاكل,مشكله في',
                'response' => 'نأسف لأي مشكلة قابلتك. هنحولك للإدارة عشان يتواصلوا معاك في أقرب وقت.',
                'needs_admin' => true,
                'sort_order' => 9,
                'is_active' => true,
            ],
            [
                'keywords' => 'شكرا,شكراً,تمام,كده كويس,كويس,ممتاز',
                'response' => 'الشكر لله. لو عندك أي استفسار تاني، إحنا موجودين.',
                'needs_admin' => false,
                'sort_order' => 10,
                'is_active' => true,
            ],
            [
                'keywords' => 'أدمن,ادمن,admin,مسؤول,مدير,الإدارة',
                'response' => 'هنحولك للإدارة حالاً عشان تساعدك.',
                'needs_admin' => true,
                'sort_order' => 11,
                'is_active' => true,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_responses');
    }
};
