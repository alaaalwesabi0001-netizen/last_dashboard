Schema::create('form_submissions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('form_id')->constrained()->onDelete('cascade');
    $table->string('submission_table'); // اسم الجدول الذي تم حفظ البيانات فيه
    $table->integer('record_id'); // ID السجل في الجدول الديناميكي
    $table->ipAddress('ip_address')->nullable(); // IP المرسل
    $table->string('user_agent')->nullable(); // متصفح المستخدم
    $table->json('metadata')->nullable(); // معلومات إضافية
    $table->timestamps();
    
    $table->index(['form_id', 'created_at']);
});