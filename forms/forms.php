Schema::create('forms', function (Blueprint $table) {
    $table->id();
    $table->string('name'); // اسم النموذج
    $table->string('table_name')->unique(); // اسم الجدول الذي سيتم إنشاؤه
    $table->string('slug')->unique(); // رابط فريد للنموذج
    $table->text('description')->nullable(); // وصف النموذج
    $table->boolean('is_active')->default(true); // حالة النموذج
    $table->integer('submissions_count')->default(0); // عدد الإرسالات
    $table->json('settings')->nullable(); // إعدادات إضافية
    $table->timestamps();
});