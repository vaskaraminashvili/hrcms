<?php

return [
    'admin_login_heading' => 'ადმინისტრაციის ავტორიზაცია',

    /*
    |--------------------------------------------------------------------------
    | Package / panel defaults (e.g. activity log, shield)
    |--------------------------------------------------------------------------
    */
    'navigation_label' => 'მომხმარებლის აქტივობები',
    'title' => 'მომხმარებლის აქტივობები',
    'model_label' => 'აქტივობა',
    'plural_model_label' => 'აქტივობები',

    /** Filament Shield: sidebar navigation group (overrides package default). */
    'shield_navigation_group' => 'როლები და უფლებები',

    /*
    |--------------------------------------------------------------------------
    | Activity log (filament-activity-log)
    |--------------------------------------------------------------------------
    */
    'event' => 'მოქმედება',
    'subject_type' => 'ობიექტის ტიპი',
    'causer' => [
        'name' => 'ინიციატორი',
    ],

    /*
    |--------------------------------------------------------------------------
    | Shared field & UI labels
    |--------------------------------------------------------------------------
    */
    'name' => 'სახელი',
    'surname' => 'გვარი',
    'name_eng' => 'სახელი (ინგლისურად)',
    'surrname_eng' => 'გვარი (ინგლისურად)',
    'personal_number' => 'პირადი ნომერი',
    'personal_number_short' => 'პ.ნ.',
    'show_parent' => 'მშობელის სახელის ჩვენება',
    'index' => 'ინდექსი',
    'email' => 'ელფოსტა',
    'birth_date' => 'დაბადების თარიღი',
    'birth_date_placeholder' => 'დაბ. თარ.',
    'employee_birthdays_this_week' => 'დაბადების დღეები ამ კვირაში',
    'employee_date_end_this_month' => 'კონტრაქტის დასრულება ამ თვეში',
    'date_end_diff' => 'დარჩენილი დრო',
    'date_end_diff_placeholder' => 'დღეები',
    'turning_age' => 'ასაკი',
    'gender' => 'სქესი',
    'gender_default' => 'male',
    'education' => 'განათლება',
    'degree' => 'ხარისხი',
    'citizenship' => 'მოქალაქეობა',
    'address' => 'მისამართი',
    'pysical_address' => 'ფაქტობრივი მისამართი',
    'parent_id' => 'მშობელი დეპარტამენტი',
    'vacancy_count' => 'ვაკანსიების რაოდენობა',
    'status' => 'სტატუსი',
    'all' => 'ყველა',
    'deleted' => 'არქივი',
    'status_default' => 'active',
    'is_active' => 'აქტიური',
    'positions_count' => 'თანამდებობები',
    'guard_name' => 'გარდის სახელი',
    'permissions_count' => 'უფლებების რაოდენობა',
    'employee_id' => 'თანამშრომელი',
    'empty' => '',
    'department_id' => 'დეპარტამენტი',
    'archived_department_id' => 'არქივში დეპარტამენტი',
    'cancel' => 'გაუქმება',
    'mobile_number' => 'ტელეფონის ნომერი',
    'mobile_number_placeholder' => 'ტელ. ნომერი',
    'account_number' => 'ანგარიშის ნომერი',
    'address_jurisdiction' => 'იურიდიული მისამართი',
    'en_address_jurisdiction' => 'იურიდიული მისამართი (ინგლისურად)',
    'address_physical' => 'ფაქტობრივი მისამართი',
    'en_address_physical' => 'ფაქტობრივი მისამართი (ინგლისურად)',
    'employee_image' => 'თანამშრომლის სურათი',
    'save' => 'შენახვა',
    'save_history' => 'შენახვა ისტორიით',
    'position_file_attachments' => 'თანამდებობის ფაილები',
    'system' => 'სისტემა',
    'position_edit' => [
        'modal_save_history_heading' => 'შენახვა პოზიციის ისტორიით?',
        'modal_save_history_description' => 'შენახული ცვლილებები ჩაიწერება თანამდებობის ისტორიაში აუდიტისთვის.',
        'modal_save_history_submit' => 'შენახვა ისტორიით',
    ],
    'place_id' => 'თანამდებობა',
    'second_position' => 'მეორე პოზიცია',
    'employment_start_date' => 'მუშაობის დაწყების თარიღი',
    'work_tenure' => 'სამუშაო სტაჟი',
    'position_changes' => 'პოზიციების ცვლილება',
    'profile' => 'პროფილი',
    'position_type' => 'თანამდებობის ტიპი',
    'staff_type' => 'შტატი',
    'date_start' => 'დაწყების თარიღი',
    'date_start_helper_text' => 'თარიღის არჩევა არაა საჭირო',
    'date_start_short' => 'დაწყ.',
    'date_end_short' => 'დასრულ.',
    'position_date_range' => 'დაწყ. - დასრულ.',
    'date_end' => 'დასრულების თარიღი',
    'date_end_placeholder' => 'დასრულ. თარ.',
    'hide_scheduled_dismissals' => 'ვადა დასრულებულის და გათავისუფლებულის დამალვა',
    'act_number' => 'აქტის ნომერი',
    'act_date' => 'აქტის თარიღი',
    'clinical' => 'კლინიკური',
    'clinical_text' => 'კლინიკური დეტალები',
    'automative_renewal' => 'ავტომატური გახანგრძლივება',
    'salary' => 'ხელფასი',
    'vacation' => 'შვებულება',
    'vacation_policy' => 'შვებულების პოლიტიკა',
    'vacation_policies' => 'შვებულების პოლიტიკები',
    'vacation_edit' => 'შვებულების რედაქტირება',
    'vacation_type' => 'შვებულების ტიპი',
    'vacation_status' => 'შვებულების სტატუსი',
    'vacation_reason' => 'შვებულების მიზეზი',
    'vacation_notes' => 'შვებულების შენიშვნები',
    'vacation_start_date' => 'შვებულების დაწყების თარიღი',
    'vacation_end_date' => 'შვებულების დასრულების თარიღი',
    'vacation_working_days_count' => 'შვებულების მუშაობის დღეები',
    'vacation_days' => 'შვებულების დღეები',
    'vacation_policy_days_per_year' => 'წლიური დღეები',
    'left_last_year_days' => 'დარჩენილი  (გასული წელი)',
    'left_calendar_year_days' => 'დარჩენილი  (მიმდინარე წელი)',
    'total_days_off' => 'დეიოფის დღეები',
    'left_days_off' => 'დარჩენილი დეიოფის დღეები',
    'transferred_days' => 'გადმოტანილი  დღეები',
    'available_vacation_days' => 'ჯამური ხელმისაწვდომი შვებულების დღეები',
    'working_days_count_helper_text' => 'შაბათი: :saturday, კვირა: :sunday.:public_holidays_line',
    'working_days_count_helper_public_holidays_none' => ' საჯარო დასვენების დღეები ამ პერიოდში სამუშაო დღეებში არ არის.',
    'working_days_count_helper_public_holidays_some' => ' საჯარო დასვენების :count დღე არ ითვლება შვებულების ბალანსში.',
    'changes' => 'ცვლილებები',
    'with_image' => 'სურათით',
    'without_image' => 'სურათის გარეშე',
    'employee_image' => 'თანამშრომლის სურათი',
    'vacation_policy_settings' => [
        'days' => 'დღეები',
        'saturday_allowed' => 'შაბათი ითვლება',
        'sunday_allowed' => 'კვირა ითვლება',
        'yes' => 'კი',
        'no' => 'არა',
    ],
    'comment' => 'კომენტარი',
    'created_at' => 'შექმნის თარიღი',
    'date_from' => 'დან',
    'date_until' => 'მდე',
    'updated_at' => 'განახლების თარიღი',
    'deleted_at' => 'წაშლის თარიღი',
    'from_year' => 'წლიდან',
    'to_year' => 'წლამდე',
    'days_count' => 'დღეების რაოდენობა',
    'days_from_last_year' => 'დღეები გასული წელიწადიდან',
    'position' => 'თანამდებობა',
    'working_days_count' => 'სამუშაო დღეების რაოდენობა',
    'type' => 'ტიპი',
    'reason' => 'მიზეზი',
    'notes' => 'შენიშვნები',
    'start_date' => 'დაწყების თარიღი',
    'end_date' => 'დასრულების თარიღი',
    'place' => 'ადგილი',
    'start_date' => 'დაწყების თარიღი',
    'end_date' => 'დასრულების თარიღი',
    'working_days_count' => 'სამუშაო დღეების რაოდენობა',
    'type' => 'ტიპი',
    'status' => 'სტატუსი',
    'active' => 'აქტიური',
    'archived' => 'დაარქივირებული',
    'employee_report_label' => 'თანამშრომლების რეპორტი',
    'reports_group_label' => 'რეპორტები',
    'created_at' => 'შექმნის თარიღი',
    'time' => 'დრო',
    'updated_at' => 'განახლების თარიღი',
    'search_by_name' => 'ძებნა სახელით ან გვარით',
    'name' => 'სახელი',
    'surname' => 'გვარი',
    'name_eng' => 'სახელი ინგლისურად',
    'surrname_eng' => 'გვარი ინგლისურად',
    'add_record' => 'ჩანაწერის დამატება',
    'add_record_button' => 'დამატება',
    'rename_files' => 'ფაილების გადარქმევა',
    'file' => 'ფაილი',
    'new_file_name' => 'ახალი სახელი',
    'file_name_hint' => 'გამოიყენეთ მხოლოდ ლათინური ასოები, ციფრები, - და _. გამოტოვების (space) ნაცვლად გამოიყენეთ _.',
    'file_renamed' => 'ფაილი გადაერქვა',
    'range_selected' => 'ცვლილების პერიოდი: :from - :to',
    'range_not_selected' => 'ცვლილების პერიოდი არ აირჩიოს',
    'position_history_title' => 'თანამდებობის ისტორია',
    'position_history_edit_title' => 'ველები ცვლილების მომენტში',
    'position_history_field_changed_helper' => 'ცვლილება: :change',
    'position_history_section_attachments' => 'დაარქივებული ფაილები',
    'position_history_attachments_description' => 'ფაილები, რომლებიც ამ ისტორიის ჩანაწერზე გადავიდა პოზიციის ისტორიით შენახვისას',
    'position_history_no_attachments' => 'დაარქივებული ფაილები არ არის',
    'changed_by' => 'ვინ შეცვალა',
    'vacation_file_attachments' => 'შვებულების ფაილები',
    'vacation_day_off_limit_exceeded' => 'დეიოფის დღეების ლიმიტი ამოწურულია',
    'vacation_day_off_limit_exceeded_body' => 'გამოყენებული :days_off დღეები',
    'day_off_adjacent_holiday' => 'არ შეგიძლიათ აღება',
    'day_off_adjacent_holiday_body' => 'არჩეული თარიღი ემთხვევა, წინ უსწრებს ან მოდის სადღესასწაულო დღეს.',
    'used_days_off_days' => 'გამოყენებული დეიოფის დღეები',
    'copied' => 'დაკოპირდა',
    'changed_fields' => [
        'salary' => 'ხელფასი',
        'position_type' => 'თანამდებობის ტიპი',
        'status' => 'თანამდებობის სტატუსი',
        'date_start' => 'დაწყების თარიღი',
        'date_end' => 'დასრულების თარიღი',
        'vacation_policy' => 'შვებულების პოლიტიკა',
        'clinical_text' => 'კლინიკური დეტალები',
        'automative_renewal' => 'ავტომატური გახანგრძლივება',
        'act_number' => 'აქტის ნომერი',
        'act_date' => 'აქტის თარიღი',
        'updated_at' => 'განახლების თარიღი',
        'created_at' => 'შექმნის თარიღი',
        'deleted_at' => 'წაშლის თარიღი',
        'comment' => 'კომენტარი',
        'place_id' => 'ადგილი',
        'staff_type' => 'შტატი',
        'clinical' => 'კლინიკური',
        'position_attachments' => 'თანამდებობის ფაილები',
    ],

    'position_history_affects' => [
        'Salary' => 'ხელფასი',
        'Status' => 'სტატუსი',
        'PositionType' => 'თანამდებობის ტიპი',
        'StaffType' => 'საშტატო / არა საშტატო',
        'DateStart' => 'დაწყების თარიღი',
        'DateEnd' => 'დასრულების თარიღი',
        'Clinical' => 'კლინიკური',
        'Place' => 'ადგილი',
        'ActNumber' => 'აქტის ნომერი',
        'ClinicalText' => 'კლინიკური დეტალები',
    ],

    'employee' => [
        'name' => 'თანამშრომელი',
    ],

    'department_parent_hint_level' => 'დონე :level',
    'department_parent_hint_root' => 'დონე 1 (ძირი)',

    'education_level' => [
        'secondary' => 'საშუალო',
        'higher' => 'უმაღლესი',
    ],

    'staff_type_option' => [
        'established' => 'საშტატო',
        'non_established' => 'არა საშტატო',
    ],

    'clinical_option' => [
        'clinical' => 'კლინიკური',
        'non_clinical' => 'არაკლინიკური',
    ],

    'tabs' => [
        'container' => 'ჩანართები',
        'basic_information' => 'ძირითადი ინფორმაცია',
    ],

    'department_status' => [
        'active' => 'აქტიური',
        'archived' => 'არქივირებული',
        'inactive' => 'არააქტიური',
    ],

    /*
    |--------------------------------------------------------------------------
    | Resource navigation & model labels
    |--------------------------------------------------------------------------
    */
    'resources' => [
        'employees' => [
            'navigation_label' => 'თანამშრომლები',
            'model_label' => 'თანამშრომელი',
            'plural_model_label' => 'თანამშრომლები',
        ],
        'places' => [
            'navigation_label' => 'თანამდებობები',
            'model_label' => 'თანამდებობა',
            'plural_model_label' => 'თანამდებობები',
        ],
        'positions' => [
            'navigation_label' => 'პოზიცია',
            'model_label' => 'პოზიციას',
            'plural_model_label' => 'პოზიციები',
        ],
        'departments' => [
            'type' => 'ტიპი',
            'navigation_label' => 'სტრუქტურა',
            'model_label' => 'სტრუქტურა',
            'plural_model_label' => 'სტრუქტურა',
            'order' => 'რიგი',
            'order_helper' => 'დაბალი რიცხვები ჩანს პირველად იმავე მშობლის ქვეშ. შექმნისას ცარიელი დატოვება ბოლოში განათავსებს.',
            'expand_all' => 'ყველას გაშლა',
            'collapse_all' => 'ყველას ჩაკეცვა',
            'show_archive' => 'არქივის ჩვენება',
            'new_structure' => 'ახალი სტრუქტურა',
            'add_child' => 'ქვე-ელემენტის დამატება',
            'edit' => 'რედაქტირება',
            'active' => 'აქტიური',
            'archived' => 'დაარქივებული',
        ],
        'public_holidays' => [
            'navigation_label' => 'სახელმწიფო დღესასწაულები',
            'model_label' => 'სახელმწიფო დღესასწაული',
            'plural_model_label' => 'სახელმწიფო დღესასწაულები',
        ],
        'vacations' => [
            'navigation_label' => 'შვებულებები',
            'model_label' => 'შვებულება',
            'plural_model_label' => 'შვებულებები',
        ],
        'vacation_policies' => [
            'navigation_label' => 'შვებულების პოლისი',
            'model_label' => 'შვებულების პოლისი',
            'plural_model_label' => 'შვებულების პოლისი',
        ],
        'position_histories' => [
            'navigation_label' => 'პოზიციის ისტორია',
            'model_label' => 'პოზიციის ისტორია',
            'plural_model_label' => 'პოზიციის ისტორია',
        ],
    ],

    'date' => 'თარიღი',

    'public_holiday_kind' => [
        'title' => 'სახელმწიფო დღესასწაულების ტიპი',
        'regular' => 'რეგულარული (სავალდებულო)',
        'exceptional' => 'გამონაკლისი (მაგ. თოვლი, სტიქია)',
        'yearly_planned' => 'დაგეგმილი წლიური დასვენება',
    ],

    'public_holiday_start_date' => 'დიაპაზონის დასაწყისი',
    'public_holiday_end_date' => 'დიაპაზონის დასასრული',
    'public_holiday_name' => 'დასახელება',
    'public_holiday_name_placeholder' => 'არასავალდებულო აღწერა',
    'public_holiday_series_id' => 'პარტიის ID',
    'public_holiday_invalid_range_title' => 'არასწორი თარიღების დიაპაზონი',
    'public_holiday_invalid_range_body' => 'დასასრული თარიღი უნდა იყოს დასაწყისის ტოლი ან მის შემდეგ.',
    'public_holiday_duplicate_days_title' => 'ზოგიერთი დღე უკვე არსებობს',
    'public_holiday_duplicate_days_body' => 'ამ დიაპაზონში ერთი ან მეტი თარიღი უკვე დარეგისტრირებულია. წაშალეთ ან შეცვალეთ არსებული ჩანაწერები.',

    /*
    |--------------------------------------------------------------------------
    | Nested admin pages (use filament.admin.* in code)
    |--------------------------------------------------------------------------
    */
    'admin' => [
        'list_places' => [
            'title' => 'თანამდებობები',
        ],
        'edit_place' => [
            'title' => 'თანამდებობის რედაქტირება',
        ],
        'list_employees' => [
            'title' => 'თანამშრომლები',
        ],
        'edit_employee' => [
            'title' => 'თანამშრომლის რედაქტირება',
            'reset_password' => 'პაროლის გადატვირთვა',
            'reset_password_modal_heading' => 'გსურთ თანამშრომლის პაროლის გადატვირთვა?',
            'reset_password_modal_description' => 'ეს გადააყენებს თანამშრომლის შესვლის პაროლს საწყის მნიშვნელობაზე და შემდეგი შესვლისას ახალი პაროლის დაყენებას მოითხოვს.',
            'reset_password_success' => 'პაროლი წარმატებით გადაიტვირთა.',
            'reset_password_no_user' => 'ამ თანამშრომელს მომხმარებლის ანგარიში არ აქვს.',
            'create_user_modal_heading' => 'გსურთ თანამშრომლისთვის მომხმარებლის ანგარიშის შექმნა?',
            'create_user_modal_description' => 'ეს შექმნის თანამშრომლისთვის შესვლის ანგარიშს საწყისი პაროლით და employee როლით.',
            'create_user_success' => 'მომხმარებლის ანგარიში წარმატებით შეიქმნა.',
            'create_user_failed' => 'მომხმარებლის ანგარიში ვერ შეიქმნა.',
            'create_user_not_allowed' => 'ამ თანამშრომლისთვის მომხმარებლის ანგარიშის შექმნა არ გაქვთ ნებადართული.',
        ],
        'view_employee' => [
            'title' => 'თანამშრომლის ნახვა',
        ],
        'list_positions' => [
            'title' => 'პოზიციები',
        ],
        'list_departments' => [
            'title' => 'დეპარტამენტები',
        ],
        'edit_position' => [
            'title' => 'პოზიციის რედაქტირება',
        ],
        'view_position' => [
            'title' => 'პოზიციის ნახვა',
        ],
        'list_roles' => [
            'title' => 'როლები',
        ],
        'position_resource' => [
            'department_vacancy_limit' => 'ამ დეპარტამენტში აქტიური თანამდებობების მაქსიმუმია :max.',
            'duplicate_employee_department_title' => 'თანამდებობა უკვე არსებობს',
            'duplicate_employee_department_body' => 'ამ თანამშრომელს უკვე აქვს თანამდებობა არჩეულ დეპარტამენტსა და ადგილში. აირჩიეთ სხვა დეპარტამენტი ან ადგილი, ან რედაქტირება გაუკეთეთ არსებულ თანამდებობას.',
        ],
    ],

    'department' => [
        'name' => 'დეპარტამენტი',
        'save_and_archive' => 'შენახვა და ისტორიის შექმნა',
        'modal_archive_heading' => 'დეპარტამენტის შენახვა და დუბლირება?',
        'modal_archive_description' => 'სახელის ან მშობლის შეცვლისას ეს დეპარტამენტი და მისი თანამდებობები არქივში გადავა, შემდეგ კი შეიქმნება ახალი ასლი თქვენი ცვლილებებით.',
        'modal_submit' => 'დიახ, გაგრძელება',
        'cancel' => 'გაუქმება',
        'cannot_delete_title' => 'დეპარტამენტის წაშლა შეუძლებელია',
        'cannot_delete_body' => 'ამ დეპარტამენტს აქვს მიბმული :count თანამდებობა(ები). ჯერ გადაანაწილეთ ან წაშალეთ ისინი.',
        'cannot_move_title' => 'დედეპარტამენტის გადატანა შეუძლებელია',
        'cannot_move_body' => 'ეს გადატანა აღემატება მაქსიმალურ სიღრმეს :max_depth დონით (ყველაზე ღრმა კვანძი მიაღწევს დონეს :required_depth).',
    ],

    'tree_departments' => [
        'new_department' => 'ახალი სტრუქტურა',
        'show_archived' => 'არქივის ჩვენება',
        'hide_archived' => 'არქივის დამალვა',
    ],

    'create_department' => [
        'back_to_tree' => 'ხეზე დაბრუნება',
    ],

    'relation_managers' => [
        'positions' => [
            'title' => 'თანამდებობები',
            'add_new_position' => 'ახალი თანამდებობის დამატება',
            'renewal' => 'გახანგრძლივება',
            'open_edit_in_new_tab' => 'ახალ ფანჯარა',
        ],
        'vacations' => [
            'title' => 'შვებულებები',
            'add_new_vacation' => 'შვებულების დამატება',
        ],
        'vacation_transfers' => [
            'title' => 'შვებულების გადატანა',
            'add_new_vacation_transfer' => 'შვებულების გადატანის დამატება',
        ],
    ],

    'infolist' => [
        'department' => 'დეპარტამენტი',
    ],

    'personal_file' => [
        'attachments' => 'დანართები',
        'personal_documents' => 'პირადობის დამადასტურებელი მოწმობა',

        'locale_georgian' => 'ქართული',
        'locale_english' => 'ინგლისური',
        'field_locale_georgian' => ':field (ქართული)',
        'field_locale_english' => ':field (ინგლისური)',

        'dates' => [
            'started_at' => 'დაწყების თარიღი',
            'ended_at' => 'დასრულების თარიღი',
            'published_at' => 'გამოქვეყნების თარიღი',
            'held_at' => 'ჩატარების თარიღი',
            'issued_at' => 'გაცემის თარიღი',
        ],

        'page_count' => 'გვერდების რაოდენობა',

        'academic_degrees' => [
            'degree' => 'ხარისხი',

            'file_label' => 'აკადემიური ხარისხის დამადასტურებელი მოწმობა',
            'other' => 'სხვა',
        ],
        'academic_position' => [
            'title' => 'თანამდებობა',
        ],
        'computer_skills' => [
            'title' => 'პროგრამა',
            'level' => 'ფლობის ხარისხი',
        ],
        'foreign_languages' => [
            'language' => 'ენა',
            'level' => 'ფლობის ხარისხი',
        ],
        'scientific_projects' => [
            'project_name' => 'პროექტის სახელწოდება',
            'institution' => 'დაწესებულება',
            'position' => 'თანამდებობა',
            'download_template' => 'Excel შაბლონის ჩამოტვირთვა',
            'import' => 'იმპორტი Excel-იდან',
            'import_modal_heading' => 'სამეცნიერო პროექტების იმპორტი',
            'import_submit' => 'იმპორტი',
            'import_file_label' => 'Excel ფაილი',
            'import_success' => 'სამეცნიერო პროექტები წარმატებით იქნა იმპორტირებული.',
        ],

        'education' => [
            'institution' => 'დაწესებულება',
            'program' => 'პროგრამა',
            'specialty' => 'სპეციალობა',
            'download_template' => 'Excel შაბლონის ჩამოტვირთვა',
            'download_filled_template' => 'შევსებული Excel-ის ჩამოტვირთვა',
            'import' => 'იმპორტი Excel-იდან',
            'import_modal_heading' => 'განათლების იმპორტი',
            'import_submit' => 'იმპორტი',
            'import_file_label' => 'Excel ფაილი',
            'import_success' => 'განათლების ჩანაწერები წარმატებით იქნა იმპორტირებული.',
            'file_label' => 'განათლების დამადასტურებელი მოწმობა',
        ],

        'work_experience' => [
            'institution' => 'დაწესებულება',
            'position' => 'თანამდებობა',
            'download_template' => 'Excel შაბლონის ჩამოტვირთვა',
            'download_filled_template' => 'შევსებული Excel-ის ჩამოტვირთვა',
            'import' => 'იმპორტი Excel-იდან',
            'import_modal_heading' => 'სამუშაო გამოცდილების იმპორტი',
            'import_submit' => 'იმპორტი',
            'import_file_label' => 'Excel ფაილი',
            'import_success' => 'სამუშაო გამოცდილება წარმატებით იქნა იმპორტირებული.',
            'sort_by_started_at' => 'დაწყების თარიღით დალაგება',
            'sort_by_ended_at' => 'დასრულების თარიღით დალაგება',
            'ended_before_started' => 'დასრულების თარიღი უნდა იყოს დაწყების თარიღის ტოლი ან მეტი. გთხოვთ გაასწოროთ ეს ჩანაწერი შენახვამდე.',
            'invalid_dates_item_label' => 'არასწორი თარიღები — :label',
        ],

        'trainings_seminars' => [
            'institution' => 'დაწესებულება',
            'topic' => 'თემა',
            'download_template' => 'Excel შაბლონის ჩამოტვირთვა',
            'download_filled_template' => 'შევსებული Excel-ის ჩამოტვირთვა',
            'import' => 'იმპორტი Excel-იდან',
            'import_modal_heading' => 'ტრენინგების და სემინარების იმპორტი',
            'import_submit' => 'იმპორტი',
            'import_file_label' => 'Excel ფაილი',
            'import_success' => 'ტრენინგები და სემინარები წარმატებით იქნა იმპორტირებული.',
            'file_label' => 'ტრენინგების და სემინარების დამადასტურებელი მოწმობა',
        ],

        'publications' => [
            'title' => 'სახელწოდება',
            'place' => 'გამოქვეყნების ადგილი',
            'co_authors' => 'ავტორები',
            'scope' => 'ტიპი',
            'scope_options' => [
                'local' => 'ადგილობრივი',
                'international' => 'საერთაშორისო',
            ],
            'indexed' => 'ინდექსირებული',
            'impact_factor' => 'იმპაქტ ფაქტორიანი',
            'classify' => 'პუბლიკაციების კლასიფიკაცია',
            'sort_by_published_at' => 'წლით დალაგება (ახალი / ძველი)',
            'clear_sort' => 'დალაგების გასუფთავება',
            'clear_sort_tooltip' => 'ხელით დალაგებული თანმიმდევრობა წაიშლება.',
            'clear_sort_description' => 'ხელით დალაგებული თანმიმდევრობა წაიშლება და პუბლიკაციები დალაგდება წლით, ახლიდან ძველისკენ. პუბლიკაციების შეუნახავი ცვლილებები დაიკარგება.',
            'clear_sort_success' => 'პუბლიკაციების დალაგება გასუფთავდა.',
            'classify_heading' => 'პუბლიკაციების კლასიფიკაცია',
            'classify_list' => 'პუბლიკაციები',
            'classify_submit' => 'გამოყენება მონიშნულებზე',
            'classify_success' => 'განახლდა :count პუბლიკაცია.',
            'classify_empty' => 'ამ თანამშრომელს ჯერ არ აქვს პუბლიკაციები.',
            'yes' => 'კი',
            'no' => 'არა',
            'download_template' => 'Excel შაბლონის ჩამოტვირთვა',
            'download_filled_template' => 'შევსებული Excel-ის ჩამოტვირთვა',
            'import' => 'იმპორტი Excel-იდან',
            'import_modal_heading' => 'პუბლიკაციების იმპორტი',
            'import_submit' => 'იმპორტი',
            'import_file_label' => 'Excel ფაილი',
            'import_success' => 'პუბლიკაციები წარმატებით იქნა იმპორტირებული.',
            'import_invalid_structure' => 'Excel ფაილის არასწორი სტრუქტურა',
            'import_invalid_structure_body' => 'ატვირთული ფაილი არ ემთხვევა ექსპორტის შაბლონს. გთხოვთ, ჩამოტვირთოთ შაბლონი და გამოიყენოთ იგივე სვეტების განლაგება (year, title_ka, title_en, authors_ka, authors_en, venue_ka, venue_en). დამატებითი სვეტები: scope, indexed, impact_factor. შევსებული ფაილი შეიძლება იწყებოდეს id სვეტით.',
        ],

        'textbooks' => [
            'title' => 'სახელწოდება',
            'publisher' => 'გამომცემელი',
            'co_authors' => 'ავტორები',
            'download_template' => 'Excel შაბლონის ჩამოტვირთვა',
            'download_filled_template' => 'შევსებული Excel-ის ჩამოტვირთვა',
            'import' => 'იმპორტი Excel-იდან',
            'import_modal_heading' => 'სახელმძღვანელოების იმპორტი',
            'import_submit' => 'იმპორტი',
            'import_file_label' => 'Excel ფაილი',
            'import_success' => 'სახელმძღვანელოები წარმატებით იქნა იმპორტირებული.',
        ],

        'scientific_forums' => [
            'title' => 'სახელწოდება',
            'international_forum_publication' => 'აბსტრაქტი/სტატია გამოქვეყნებულია საერთაშორისო ფორუმის შრომათა კრებულში',
            'participation_form' => 'მოხსენების დასახელება',
            'participation_role' => 'როლი',
            'participation_role_other' => 'სხვა',
            'participation_role_options' => [
                'attendee' => 'დამსწრე',
                'speaker' => 'მომხსენებელი',
                'other' => 'სხვა',
            ],
            'scope' => 'ტიპი',
            'download_template' => 'Excel შაბლონის ჩამოტვირთვა',
            'download_filled_template' => 'შევსებული Excel-ის ჩამოტვირთვა',
            'import' => 'იმპორტი Excel-იდან',
            'import_modal_heading' => 'სამეცნიერო ფორუმების იმპორტი',
            'import_submit' => 'იმპორტი',
            'import_file_label' => 'Excel ფაილი',
            'import_success' => 'სამეცნიერო ფორუმებში მონაწილეობა წარმატებით იქნა იმპორტირებული.',
        ],

        'scholarships_awards' => [
            'title' => 'სახელწოდება',
            'issuer' => 'გამცემი ორგანიზაცია',
            'grant_details' => 'გრანტი',
            'download_template' => 'Excel შაბლონის ჩამოტვირთვა',
            'download_filled_template' => 'შევსებული Excel-ის ჩამოტვირთვა',
            'import' => 'იმპორტი Excel-იდან',
            'import_modal_heading' => 'სტიპენდიებისა და ჯილდოების იმპორტი',
            'import_submit' => 'იმპორტი',
            'import_file_label' => 'Excel ფაილი',
            'import_success' => 'სტიპენდიები და ჯილდოები წარმატებით იქნა იმპორტირებული.',
        ],

        'other' => [
            'title' => 'დოკუმენტის სახელწოდება',
            'documents' => 'დოკუმენტები',
        ],

        'tabs' => [
            'academic_position' => 'აკადემიური თანამდებობა',
            'education' => 'განათლება',
            'academic_degrees' => 'აკადემიური ხარისხები',
            'work_experience' => 'სამუშაო გამოცდილება',
            'scientific_projects' => 'სამეცნიერო პროექტები',
            'trainings_seminars' => 'ტრენინგები, სემინარები',
            'publications' => 'პუბლიკაციები',
            'textbooks' => 'სახელმძღვანელოები',
            'scientific_forums' => 'სამეცნიერო ფორუმებში მონაწილეობა',
            'scholarships_awards' => 'სტიპენდიები / ჯილდოები / სახელმწიფო პრემიები',
            'foreign_languages' => 'უცხოური ენების ფლობის ხარისხი',
            'computer_skills' => 'კომპიუტერული პროგრამების ფლობის ხარისხი',
            'other' => 'სხვა',
        ],

    ],

    'employee_panel' => [
        'forgot_password' => 'დაგავიწყდათ პაროლი?',
        'password_help' => 'პაროლის აღსადგენად გამოგვიგზავნეთ წერილი ქვემოთ მითითებულ მისამართზე. წერილში მიუთითეთ თქვენი პირადი ნომერი.',
        'copy_email' => 'მისამართის კოპირება',
        'email_copied' => 'მისამართი დაკოპირდა.',
        'copy_failed' => 'კოპირება ვერ მოხერხდა. მონიშნეთ მისამართი და დააკოპირეთ ხელით.',
        'login_email_label' => 'შეიყვანეთ თქვენი პირადი ნომერი და ბოლოს დაუმატეთ @tsmu.edu',
        'login_heading' => 'თანამშრომლის ავტორიზაცია',
    ],

    'review_panel' => [
        'login_heading' => 'პერსონალური მონაცემების გადამოწმება',
    ],

];
