Schema::create('form_fields', function (Blueprint $table) {
    $table->id();
    $table->foreignId('form_id')->constrained()->onDelete('cascade');
    $table->string('field_name'); // اسم الحقل في قاعدة البيانات
    $table->string('label'); // التسمية المعروضة للمستخدم
    $table->enum('field_type', [
        'text',
        'textarea',
        'number',
        'email',
        'tel',
        'date',
        'datetime',
        'select',
        'radio',
        'checkbox',
        'file',
        'image',
        'password',
        'hidden',
        'url'
    ]); // نوع الحقل
    $table->integer('sort_order')->default(0); // ترتيب الحقل
    $table->boolean('is_required')->default(false); // إلزامية الحقل
    $table->text('placeholder')->nullable(); // نص داخل الحقل
    $table->json('validation_rules')->nullable(); // قواعد التحقق
    $table->json('options')->nullable(); // خيارات للحقول (select, radio, checkbox)
    $table->string('default_value')->nullable(); // قيمة افتراضية
    $table->integer('max_length')->nullable(); // الحد الأقصى للطول
    $table->text('help_text')->nullable(); // نص مساعد
    $table->boolean('is_searchable')->default(false); // هل الحقل قابل للبحث؟
    $table->timestamps();
    
    $table->index(['form_id', 'sort_order']);
});