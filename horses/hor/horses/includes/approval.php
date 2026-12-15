<?php
declare(strict_types=1);

function approvalActionLabel(string $code): string
{
    $labels = [
        'CREATE_WAITING_SAMPLE'=>'إضافة خيل جديد',
        'COMPLETE_SAMPLE_REGISTRATION'=>'إضافة رقم العينة ورقم الطرد',
        'UPDATE_LAB_RESULT'=>'تسجيل/تعديل نتيجة المخبر',
        'REPLACE_PARENT_SAMPLE'=>'استبدال عينة الأب/الأم',
        'CREATE_LAB_RESEND_BATCH'=>'إنشاء دفعة إعادة إرسال للمخبر',
        'UPDATE_TATTOO'=>'إضافة/تعديل رقم الوشم و UELN',
        'TRANSFER_OWNERSHIP'=>'نقل ملكية خيل',
        'UPDATE_HORSE'=>'تعديل بيانات خيل',
        'UPDATE_HORSE_NOTES'=>'تعديل ملاحظات خيل',
        'UPDATE_HORSE_PROFILE'=>'تعديل ذاتية خيل',
        'CREATE_HALTER'=>'إضافة رسن',
        'CREATE_OWNER'=>'إضافة مالك', 'UPDATE_OWNER'=>'تعديل مالك',
        'CREATE_BREEDER'=>'إضافة مولد', 'UPDATE_BREEDER'=>'تعديل مولد',
        'CREATE_PEDIGREE_ANCESTOR'=>'إضافة خيل/سلف في الأنساب',
        'UPDATE_PEDIGREE_ANCESTOR'=>'تعديل سلف في الأنساب',
        'UPDATE_PEDIGREE_HORSE'=>'تعديل بيانات خيل من دائرة الأنساب',
        'HORSE_NAME_CHANGE'=>'تغيير اسم الخيل/المحافظة',
        'APPROVE_PEDIGREE_BOOK_RANGE'=>'اعتماد مجال كتاب الأنساب',
        'CREATE_IMPORT_EXPORT_OPERATION'=>'إضافة عملية استيراد/تصدير',
        'CREATE_IMPORT_EXPORT_PARTY'=>'إضافة مستورد/مصدر',
        'CREATE_EVENT'=>'إضافة فعالية', 'UPDATE_EVENT'=>'تعديل فعالية', 'DELETE_EVENT'=>'حذف فعالية',
        'CREATE_ARTICLE'=>'إضافة خبر/مقال', 'UPDATE_ARTICLE'=>'تعديل خبر/مقال', 'DELETE_ARTICLE'=>'حذف خبر/مقال',
        'CREATE_SERVICE'=>'إضافة خدمة', 'UPDATE_SERVICE'=>'تعديل خدمة', 'DELETE_SERVICE'=>'حذف خدمة',
        'CREATE_FAQ'=>'إضافة سؤال شائع', 'UPDATE_FAQ'=>'تعديل سؤال شائع', 'DELETE_FAQ'=>'حذف سؤال شائع',
        'CREATE_LOCATION'=>'إضافة موقع مديرية', 'UPDATE_LOCATION'=>'تعديل موقع مديرية', 'DELETE_LOCATION'=>'حذف موقع مديرية',
    ];
    return $labels[$code] ?? $code;
}

function approvalIsApproved(PDO $pdo, string $action, string $entityType, int $entityId): bool
{
    $q=$pdo->prepare("SELECT status FROM approval_requests WHERE action_code=? AND entity_type=? AND entity_id=? ORDER BY id DESC LIMIT 1");
    $q->execute([$action,$entityType,$entityId]);
    $status=$q->fetchColumn();
    return $status===false || $status==='APPROVED'; // السجلات القديمة قبل تركيب النظام تمر بشكل طبيعي
}
