<?php
declare(strict_types=1);
function approvalCorrectionPath(array $r): ?string {
 $role=$r['department_code']; $code=$r['action_code'];
 $map=[
 'REGISTRATION_DEPARTMENT'=>['CREATE_WAITING_SAMPLE'=>'registration/all_horses','UPDATE_HORSE'=>'registration/all_horses','UPDATE_HORSE_NOTES'=>'horses/profile','UPDATE_HORSE_PROFILE'=>'horses/profile','CREATE_OWNER'=>'registration/owners','UPDATE_OWNER'=>'registration/owners','CREATE_BREEDER'=>'registration/breeders','UPDATE_BREEDER'=>'registration/breeders','CREATE_HALTER'=>'registration/halters','TRANSFER_OWNERSHIP'=>'registration/ownership_transfer','UPDATE_TATTOO'=>'registration/all_horses'],
 'SAMPLES_DEPARTMENT'=>['COMPLETE_SAMPLE_REGISTRATION'=>'samples/pending_new_horses','UPDATE_LAB_RESULT'=>'samples/results','REPLACE_PARENT_SAMPLE'=>'samples/excluded','CREATE_LAB_RESEND_BATCH'=>'samples/resend','UPDATE_TATTOO'=>'samples/all_hores'],
 'PEDIGREE_DEPARTMENT'=>['CREATE_PEDIGREE_ANCESTOR'=>'pedigree/horses','UPDATE_PEDIGREE_ANCESTOR'=>'pedigree/horses','UPDATE_PEDIGREE_HORSE'=>'pedigree/horses','HORSE_NAME_CHANGE'=>'pedigree/horse_name_change','APPROVE_PEDIGREE_BOOK_RANGE'=>'pedigree/pedigree'],
 'IMPORT_EXPORT_DEPARTMENT'=>['CREATE_IMPORT_EXPORT_OPERATION'=>'parties/operations','CREATE_IMPORT_EXPORT_PARTY'=>'parties/parties'],
 'EVENTS_DEPARTMENT'=>['CREATE_EVENT'=>'events/events','UPDATE_EVENT'=>'events/events','DELETE_EVENT'=>'events/events'],
 'WEBSITE_ADMIN'=>['CREATE_ARTICLE'=>'site_admin/articles','UPDATE_ARTICLE'=>'site_admin/article_form','DELETE_ARTICLE'=>'site_admin/articles','CREATE_SERVICE'=>'site_admin/services','UPDATE_SERVICE'=>'site_admin/service_form','DELETE_SERVICE'=>'site_admin/services','CREATE_FAQ'=>'site_admin/faqs','UPDATE_FAQ'=>'site_admin/faqs','DELETE_FAQ'=>'site_admin/faqs','CREATE_LOCATION'=>'site_admin/locations','UPDATE_LOCATION'=>'site_admin/location_form','DELETE_LOCATION'=>'site_admin/locations']];
 $path=$map[$role][$code]??null;
 if($path===null)return null;
 if(in_array($path,['site_admin/article_form','site_admin/service_form','site_admin/location_form'],true) && (int)$r['entity_id']>0)$path.='?id='.(int)$r['entity_id'];
 if($code==='TRANSFER_OWNERSHIP') $path.='?correction_id='.(int)$r['id'];
 return $path;
}
