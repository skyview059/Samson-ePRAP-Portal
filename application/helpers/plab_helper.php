<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Last name of the logged-in student, for greetings.
 * Falls back to the full name when no last name is saved.
 */
function getStudentLastName()
{
    $student = get_instance()->db->select('lname')
        ->get_where('students', ['id' => (int) getLoginStudentData('student_id')])
        ->row();
    $last_name = $student ? trim((string) $student->lname) : '';

    return $last_name !== '' ? $last_name : trim((string) getLoginStudentData('student_name'));
}

/**
 * Links of the purple top bar. Also shown in the phone drawer of the sidebar.
 *
 * @return array [['label' => , 'url' => , 'active' => bool], ...]
 */
function student_top_links()
{
    $page  = get_instance()->uri->segment(1);
    $links = [
        ['Home', 'https://www.eprap.com/', false],
        ['About Us', 'https://www.eprap.com/about-us', false],
        ['OSCE Assessment', 'https://www.eprap.com/osce-assessment', false],
        ['Contact Us', 'https://www.eprap.com/contact-us', false],
        ['Book Course', site_url('book-course'), $page == 'book-course'],
        ['Subscription', site_url('book-subscription'), $page == 'book-subscription'],
    ];

    if (getLoginStudentData('student_id')) {
        $links[] = ['My Account', site_url('profile'), $page == 'profile'];
        $links[] = ['Messages', site_url('student-messages'), $page == 'student-messages'];
    } else {
        $links[] = ['Login', site_url('login'), $page == 'login'];
        $links[] = ['Register', site_url('sign-up'), $page == 'sign-up'];
    }

    return array_map(function ($link) {
        return ['label' => $link[0], 'url' => $link[1], 'active' => $link[2]];
    }, $links);
}

/**
 * Student sidebar. Each item is link => [icon, label]; a full URL opens in a new tab.
 * 'my-account' is only an id: its links are in 'children', and the group opens
 * on the dashboard and when the current $tab is one of its children.
 */
function sidebar_links($tab = '')
{
    $menus = [
        ''                  => ['fa-home', 'Dashboard'],
        'scenario-practice' => ['fa-users', 'Clinical Case Bank'],
        'https://geniusclass.co.uk/candidate/courses/12/classrooms' => ['fa-video-camera', 'Recorded Lectures'],
        'mock'              => ['fa-list-ul', 'Online Mock'],
        'exams'             => ['fa-pencil', 'Mock Exam'],
        'results'           => ['fa-signal', 'Results'],
        'student-messages'  => ['fa-envelope', 'Student Messages'],
        'my-account'        => [
            'icon'     => 'fa-user',
            'label'    => 'My Account',
            'children' => [
                'personal-development-plan' => 'Personal Development',
                'individual-learning-plan'  => 'Individualized Plan',
                'applied-jobs'              => 'Apply to Jobs',
                'jobs'                      => 'Job Board',
                'study-plan'                => 'Study Plan',
                'practices'                 => 'Practice Booking',
                'profile'                   => 'Profile',
                'job-profile'               => 'Job Profile',
                'stage'                     => 'Update Stage',
                'docs'                      => 'Documents',
                'messages'                  => 'Admin Messages',
                'change-password'           => 'Change Password',
            ],
        ],
        'booking'           => ['fa-book', 'My Courses'],
        site_url('book-subscription')  => ['fa-credit-card', 'Subscription'],
        'understand'        => ['fa-graduation-cap', 'Understanding Results'],
        'contact-us'        => ['fa-phone', 'Contact us'],
        'https://www.geniusclass.co.uk/' => ['fa-globe', 'Genius Class'],
        'logout'            => ['fa-power-off', 'Logout'],
    ];

    $html = '<nav class="ep-sidebar" id="ep-sidebar" aria-label="Student menu"><ul class="ep-menu">';
    foreach ($menus as $link => $menu) {
        if (isset($menu['children'])) {
            $html .= sidebar_submenu($link, $menu, $tab);
            continue;
        }

        $is_active = ($link == (string) $tab);
        $is_url    = strpos($link, 'http') === 0;
        $html .= '<li' . ($is_active ? ' class="is-active"' : '') . '>'
               . '<a href="' . ($is_url ? $link : site_url($link)) . '"'
               . ($is_url ? ' target="_blank" rel="noopener"' : '')
               . ($is_active ? ' aria-current="page"' : '') . '>'
               . '<i class="ep-ico fa ' . $menu[0] . '" aria-hidden="true"></i>' . $menu[1] . '</a></li>';
    }
    $html .= '</ul>';

    // The top bar links have no room on small screens, so the drawer shows them here.
    $html .= '<div class="ep-site-links"><p>ePRAP website</p><ul class="ep-menu">';
    foreach (student_top_links() as $item) {
        $html .= '<li><a href="' . $item['url'] . '">' . $item['label'] . '</a></li>';
    }
    $html .= '<li><a href="' . site_url('student-messages/find-a-study-partner') . '">Find A Study Partner</a></li>';
    $html .= '</ul></div></nav>';

    return $html;
}

/**
 * Renders one expandable sidebar group. The open/close script is in assets/theme/js/scripts.js.
 *
 * @param string $id    Group key from sidebar_links(), e.g. 'my-account'
 * @param array  $group ['icon' => fa class, 'label' => text, 'children' => [link => text, ...]]
 * @param string $tab   Current active tab
 */
function sidebar_submenu($id, $group, $tab = '')
{
    $target = 'ep-sub-' . $id;
    $open   = ((string) $tab === '') || isset($group['children'][$tab]);

    $html = '<li><button class="ep-group" type="button" aria-expanded="' . ($open ? 'true' : 'false') . '" aria-controls="' . $target . '">'
          . '<i class="ep-ico fa ' . $group['icon'] . '" aria-hidden="true"></i>' . $group['label']
          . '<i class="ep-caret fa fa-angle-down" aria-hidden="true"></i></button>'
          . '<ul class="ep-submenu" id="' . $target . '"' . ($open ? '' : ' hidden') . '>';
    foreach ($group['children'] as $link => $label) {
        $is_active = ($link == $tab);
        $html .= '<li' . ($is_active ? ' class="is-active"' : '') . '><a href="' . site_url($link) . '"'
               . ($is_active ? ' aria-current="page"' : '') . '>' . $label . '</a></li>';
    }

    return $html . '</ul></li>';
}

function getStageOfProgess()
{

    $student_id = (int)getLoginStudentData('student_id');

    $ci =& get_instance();
    $ci->db->select('p.title');
    $ci->db->from('student_progressions as sp');
    $ci->db->join('progressions as p', 'sp.progression_id=p.id', 'LEFT');

    $ci->db->where('sp.student_id', $student_id);
    $ci->db->where('sp.completed', 'Yes');
    $ci->db->order_by('p.order_id', 'DESC');

    $progress = $ci->db->get()->row();
    if (!$progress) {
        return '<p><em>Please <a href="stage">click here</a> to set your stage of progression</em></p>';
    }
    $html = '<div class="div done">';
//    $html .= '<i class="fa fa-check-square"></i>&nbsp';
    $html .= '<i class="fa fa-hand-o-right"></i>&nbsp';
//    $html .= '<i class="fa fa-caret-right"></i>&nbsp';
//    $html .= '<i class="fa fa-chevron-right"></i>&nbsp';
    $html .= $progress->title;
    $html .= '</div>';
    return $html;

    //echo $ci->db->last_query();

//    $html = '';
//    foreach($progress as $p ){
//        $html .= '<li class="done">';
//        $html .= '<i class="fa fa-check-square"></i>&nbsp';
//        $html .= $progress->title;
//        $html .= '</li>';
//    }
//    return $html;
}

function passOrFailColor($str = 'Pass')
{
    if ($str == 'Pass') {
        return '<b style="color:green;text-weight:bold;">Pass</b>';
    } else {
        return '<b style="color:red;text-weight:bold;">Fail</b>';
    }
}

function multiDateFormat($str)
{
    if (empty($str)) {
        return '--';
    }
    $arr   = explode(',', $str);
    $qty   = count($arr);
    $loop  = $qty - 2;
    $first = [];
    for ($i = 0; $i <= $loop; $i++) {
        $first[] = date('dS M', strtotime($arr[$i]));
    }
    $output = implode(', ', $first);
    $second = ' And ' . date('dS M Y', strtotime($arr[$qty - 1]));
    return $output . $second;

}

function getPhoto_v2($photo, $name, $width = 80, $height = 80, $zc = 2)
{
    $ci = &get_instance();
    $ci->load->library('spaces');

    if ($photo && $ci->spaces->isEnabled()) {
        $img = spacesUrl($photo);
        return "<img src='{$img}' class='img-cercle' title='{$name}'/>";
    }

    $filename = dirname(BASEPATH) . "/{$photo}";
    if ($photo && file_exists($filename)) {
        $src = base_url($photo);
        $img = base_url("timthumb.php?src={$src}&h={$height}&w={$width}&zc={$zc}");
        return "<img src='{$img}' class='img-cercle' title='{$name}'/>";
    } else {
        return name2imgView($name, $width, $height);
    }
}

function name2imgView($name)
{
    $arr   = explode(' ', strtoupper($name));
    $short = substr_fk($arr[0], 0, 1) . substr_fk($arr[1], 0, 1);
    return "<div class='name2img'>{$short}</div>";
}

function getPhoto_v3($photo, $gender, $name = 'Student', $width = 80, $height = 80, $zc = 2, $id = false)
{
    $ci = &get_instance();
    $ci->load->library('spaces');

    if ($photo && $ci->spaces->isEnabled()) {
        $img = spacesUrl($photo);
        $new_id = ($id == true) ? "id='results'" : '';
        return "<img {$new_id} src='{$img}' title='{$name}'  style=\"width:{$width}px; height:{$height}px;\" class='img-cercle' />";
    }

    $filename = dirname(BASEPATH) . "/{$photo}";
    if ($photo && file_exists($filename)) {
        $src = base_url($photo);
//        $img = base_url("timthumb.php?src={$src}&h={$height}&w={$width}&zc={$zc}");
        $img = $src;
    } else {
        $str = strtolower_fk($gender);
        if (empty($str)) {
            $str = 'male';
        }
        $img = "uploads/{$str}.png";
    }
    $new_id = ($id == true) ? "id='results'" : '';
    return "<img {$new_id} src='{$img}' title='{$name}'  style=\"width:{$width}px; height:{$height}px;\" class='img-cercle' />";
}

function name2imgViewV3($name, $width = 60, $height = 60)
{
    $arr   = explode(' ', strtoupper($name));
    $short = substr_fk($arr[0], 0, 1) . substr_fk($arr[1], 0, 1);
    $style = '';
    if ($width !== 60 and $height !== 60) {
        $style = "style=\"width:{$width}px;height:{$height}px\"";
    }
    return "<div class='name2img-v3' {$style}><span>{$short}</span></div>";
}

function getStudentProcessBar()
{
    $student_id = getLoginStudentData('student_id');
    $ci         =& get_instance();
    $stage      = $ci->db->where('student_id', $student_id)->count_all_results('student_progressions');
    $files      = $ci->db->where('student_id', $student_id)->count_all_results('files');
    $job_pro    = $ci->db->where('student_id', $student_id)->count_all_results('student_job_profile');
    $mock       = $ci->db->where('student_id', $student_id)->where('status', 'Enrolled')->count_all_results('student_exam_enrollments');

    $html = '<div class="row">
                <div class="col-md-12">
                    <div class="progressbar-wrapper">
                        <ul class="progressbar">
                            <li class="active"><i class="fa fa-user" aria-hidden="true"></i>Profile</li>';

    if ($files > 0) {
        $html .= '<li class="active document"><i class="fa fa-file-text" aria-hidden="true"></i>Documents</li>';
    } else {
        $html .= '<li class="document"><a href="docs"><i class="fa fa-file-text" aria-hidden="true"></i>Documents</a></li>';
    }
    if ($stage > 0) {
        $html .= '<li class="active progresa"><i class="fa fa-signal" aria-hidden="true"></i>Stage of Progression</li>';
    } else {
        $html .= '<li class="progresa"><a href="stage"><i class="fa fa-signal" aria-hidden="true"></i>Stage of Progression</a></li>';
    }

    if ($job_pro > 0) {
        $html .= '<li class="active jobprofile"><i class="fa fa-file-powerpoint-o" aria-hidden="true"></i>Job Profile</li>';
    } else {
        $html .= '<li class="jobprofile"><a href="job-profile"><i class="fa fa-file-powerpoint-o" aria-hidden="true"></i>Job Profile</a></li>';

    }

    if ($mock > 0) {
        $html .= '<li class="active mockbooking"><i class="fa fa-check-circle-o" aria-hidden="true"></i>Mock Booking</li>';
    } else {
        $html .= '<li class="mockbooking"><a href="exams"><i class="fa fa-check-circle-o" aria-hidden="true"></i>Mock Booking</a></li>';
    }

    $html .= '</ul>
                    </div>
                    
                </div>
                
            </div> ';
    return $html;
}

function job_specilatiy_rel($specialties)
{
    $data = [];
    foreach ($specialties as $opt) {
        if (array_key_exists('specialty_id', $opt)) {
            $data[] = $opt;
        }
    }
    return $data;
}

function openBySwitch($data)
{
    if ($data->opened_by == 'Student') {
        $data = [
            'sender'   => "{$data->student} (Student)",
            'receiver' => "{$data->teacher} ({$data->label})",
        ];
    } else {
        $data = [
            'sender'   => "{$data->teacher} ({$data->label})",
            'receiver' => "{$data->student} (Student)",
        ];
    }

    return $data;
}

function isEditLocked($id, $status, $url = 'delete_doc')
{
    $btn = '<span id="sbtn-' . $id . '">';
    if ($status == 'Locked') {
        $btn .= '<span class="btn btn-danger btn-xs disabled" title="Admin Locked File">';
        $btn .= '<i class="fa fa-lock"></i> Locked </span>';
    } else {
        $link = site_url("{$url}/{$id}");
        $btn  .= "<a href=\"{$link}\" class='btn btn-danger btn-xs' onclick=\"return confirm('Confirm Delete');\">
            <i class='fa fa-times'></i> 
            Delete
        </a>";
    }
    $btn .= '</span>';
    return $btn;
}

function nameOfDocuments()
{
    $options = [
        'Passport'                       => 'Passport',
        'Date of entry into the UK'      => 'Date of entry into the UK (stamp page)',
        'PLAB 2 Course Payment'          => 'PLAB 2 Course Payment',
        'Registration form'              => 'Registration form (optional)',
        'GMC online booking screen shot' => 'GMC online booking screen shot',
        'Other'                          => 'Other',
    ];
    $html    = '';
    foreach ($options as $label => $name) {
        $html .= "<option value='{$label}'>{$name}</option>";
    }
    return $html;
}

function GBP($number)
{
    return '&pound;' . number_format_fk($number, 2);
}

function showBookingDates($course, $course_payment_id)
{

    $json  = $course['dates'];
    $id    = $course['id'];
    $dates = json_decode($json);

    if (empty($dates)) {
        return '<p><small>No Date Found to Enroll<small></p>';
    }

    $isSelected = (isset($course['isSelected']) && $course['isSelected'] > 0) ? '' : 'hidden';
    $checkbox   = "<div id='slot_{$id}' class='slots {$isSelected}'>";

    foreach ($dates as $date) {
        $checked = '';
        if (!$date->qty) {
            if ($course_payment_id) {
                $checked = ($date->id == $date->inCart) ? ' checked="checked"' : '';
            }

            $checkbox .= '<label>';
            $checkbox .= " <input type='radio' class='ckbx' 
                            name='slot_id[{$id}]' 
                            id='date_{$id}_$date->id' 
                            value=\"{$date->id}\" {$checked} />  &nbsp;";

        } else {
            $checkbox .= '<label class="text-red">';
        }


//        $checkbox .= "{$date->s_date} ({$date->AvailableSeat})";
        $checkbox .= date('d M y H:i A', strtotime($date->start_date)) . " ({$date->AvailableSeat})";

        $checkbox .= "</label>";
    }
    $checkbox .= '</div>';

    return $checkbox;
}

function courseNavTab($active)
{
    $tabs = [
        'booking'         => '<i class="fa fa-check-square-o"></i> My Course(s)',
        'booking/course'  => '<i class="fa fa-anchor"></i> Book Course',
        'booking/payment' => '<i class="fa fa-gbp"></i> Payment Log',
    ];

    $nav = '<ul class="nav nav-tabs">';
    foreach ($tabs as $url => $tab) {
        $nav .= '<li';
        $nav .= ($url == $active) ? ' class="active"' : '';
        $nav .= '><a href="' . site_url($url) . '">';
        $nav .= $tab;
        $nav .= '</a>';
        $nav .= '</li>';
    }
    $nav .= '</ul>';
    return $nav;
}

function practiceNavTab($active)
{
    $tabs = [
        'practices'        => '<i class="fa fa-check-square-o"></i> Book Practice',
        'practices/booked' => '<i class="fa fa-anchor"></i> My Practice',
    ];

    $nav = '<ul class="nav nav-tabs">';
    foreach ($tabs as $url => $tab) {
        $nav .= '<li';
        $nav .= ($url == $active) ? ' class="active"' : '';
        $nav .= '><a href="' . site_url($url) . '">';
        $nav .= $tab;
        $nav .= '</a>';
        $nav .= '</li>';
    }
    $nav .= '</ul>';
    return $nav;
}

function viewOrPayInvoice($ID, $Status, $Timeout)
{
    $btn = '';
    if ($Status == 'Paid') {
        $btn .= '<span id="' . $ID . '" class="view-invoice btn btn-xs btn-primary">';
        $btn .= '<i class="fa fa-bars"></i>';
        $btn .= ' View Invoice';
        $btn .= '</span>';
        return $btn;
    }

    if ($Timeout == 'No') {
        $btn .= '<a href="booking/checkout/' . $ID . '" class="btn btn-xs btn-primary">';
        $btn .= '<i class="fa fa-play"></i>';
        $btn .= ' Pay Now';
        $btn .= '</a>';
    }

    if ($Timeout == 'Yes') {
        $btn .= '<span class="btn btn-xs btn-danger">';
        $btn .= '<i class="fa fa-ban"></i>';
        $btn .= ' Payment Timeout';
        $btn .= '</span>';
    }

    return $btn;
}

function getInvoiceCourses($payment_id)
{
    $ci =& get_instance();

    $ci->db->select('c.name as course');
    $ci->db->from('course_booked as cb');
    $ci->db->join('courses as c', 'c.id=cb.course_id');
    $ci->db->where('course_payment_id', $payment_id);
    $ci->db->where('cb.type', 'course');
    $courses = $ci->db->get()->result();
    if ($courses) {
        $html = '';
        foreach ($courses as $c) {
            $html .= $c->course . '<br>';
        }
        echo '<strong>Courses Selected: </strong>' .$html;
    } else {
        $ci->db->select('e.name');
        $ci->db->from('course_booked as cb');
        $ci->db->join('exams as e', 'e.id=cb.course_id');
        $ci->db->where('course_payment_id', $payment_id);
        $ci->db->where('cb.type', 'practice');
        $practice = $ci->db->get()->row();
        if($practice){
            echo '<strong>Practice Selected: </strong>' .$practice->name;
        } else {
            echo '<strong>Course/Practice Selected: </strong>' .'N/A';
        }
    }
}

function findOutPayoutTime($purchased_on, $limit = 30)
{
    $time_limit   = time();
    $time_start   = strtotime($purchased_on);
    $limit_in_sec = (($limit * 60) - ($time_limit - $time_start));
    return $limit_in_sec;
}

function refundPercentage($days_left)
{
    if ($days_left >= 28) {
        return '100';
    } elseif ($days_left >= 21) {
        return '50';
    } elseif ($days_left >= 14) {
        return '25';
    } else {
        return '0';
    }
}

function refundAmount($price, $days_left)
{
    $percentage = refundPercentage($days_left);
    if ($percentage > 0) {
        return round(($price * ($percentage / 100)), 2);
    } else {
        return 0;
    }
}

function timeToSec($time)
{
    $totalSeconds = intval($time) * 60;
    $minutes      = str_pad(intval($totalSeconds / 60), 2, '0', STR_PAD_LEFT);
    $seconds      = str_pad(intval($totalSeconds % 60), 2, '0', STR_PAD_LEFT);
    return "{$minutes}:{$seconds}";
}

function scenarioPracticePurchaseStatus($student_id, $course_id)
{
    $ci =& get_instance();
    $ci->db->select('cb.id, pp.title as package_name, pp.scenario_type');
    $ci->db->where('cp.student_id', $student_id);
    $ci->db->where('cb.course_id', $course_id);
    $ci->db->where('cb.type', 'practice');
    $ci->db->where('cb.status', 'Confirmed');
    $ci->db->where('cb.expiry_date >=', date('Y-m-d'));
    $ci->db->from('course_booked as cb');
    $ci->db->join('course_payments as cp', 'cp.id=cb.course_payment_id', 'LEFT');
    $ci->db->join('practice_packages as pp', 'pp.id=cb.practice_package_id', 'LEFT');
    return $ci->db->get()->row();
//    return $ci->db->count_all_results();
}

function getPackageScenarioTypeName($type, $exam_id = 0)
{

    $exam_name = ($exam_id) ? getExamName($exam_id) : 'PLAB 2';

    // "PLAB" refers to Professional and Linguistic Assessments Board
    switch ($type) {
        case 'New':
            return "{$exam_name} New Scenario";
        case 'Old':
            return "{$exam_name} Scenario Bank";
        case 'Both':
            return "Complete {$exam_name} Scenario Bank";
        default:
            return 'N/A';
    }
}


function studentID($id)
{
    return 'S-' . str_pad($id, 5, '0', STR_PAD_LEFT);
}

//WhatsApp chat link (wa.me) when a number exists
function getWhatsAppChatLink($code, $number)
{
    if (trim((string) $number) == '') {
        return '<span class="text-muted"><i class="fa fa-whatsapp"></i> &mdash;</span>';
    }

    $display = "+{$code}{$number}";
    $digits  = preg_replace('/\D/', '', $code . $number);

    return '<a href="https://wa.me/' . $digits . '" target="_blank" title="Open WhatsApp Chat">'
         . '<i class="fa fa-whatsapp"></i> ' . $display . '</a>';
}

function getDropDownStudentList($id = 0)
{
    $ci = &get_instance();
    $ci->db->select('id, title, fname, mname, lname, gmc_number, email');
    $ci->db->select('CONCAT("+", phone_code,phone) as phone_no');
    $ci->db->select('CONCAT("+", whatsapp_code,whatsapp) as whatsapp_no');
    $students = $ci->db->get('students')->result();
    $options  = '<option value="0">--Select Student--</option>';
    foreach ($students as $stu) {
        $full_name = ($stu->title) ? $stu->title . ' ' : '';
        $full_name .= ($stu->fname) ? $stu->fname . ' ' : '';
        $full_name .= ($stu->mname) ? $stu->mname . ' ' : '';
        $full_name .= ($stu->lname) ?: '';
        $whatsapp_no = ($stu->whatsapp_no) ? "WA: {$stu->whatsapp_no}" : '';
        $student_id = studentID($stu->id);

        $options .= '<option value="' . $stu->id . '" ';
        $options .= ($stu->id == $id) ? 'selected="selected"' : '';
        // $options .= ">{$full_name}, {$stu->email}, {$stu->gmc_number}, Ph: {$stu->phone_no}, Wa: {$stu->whatsapp_no}</option>";
        $options .= ">{$student_id} - {$full_name}, {$stu->email}, {$whatsapp_no} </option>";
        // $options .= ">{$full_name}</option>";
    }
    return $options;
}

function getDropDownUserList4Std($id = 0, $label = '--Select--')
{
    $ci = &get_instance();

    $student_id = (int)getLoginStudentData('student_id');

    $ci->db->select('u.id, CONCAT(u.first_name," ", u.last_name) as full_name');
    $ci->db->select('r.role_name');
//    $ci->db->where_not_in('u.role_id', [1]);
//    $ci->db->where('u.role_id', 3);
    $ci->db->from('users as u');
    $ci->db->join('roles as r', 'u.role_id = r.id', 'LEFT');

    //SELECT user_id FROM `user_students_relation` WHERE student_id = 2
    $ci->db->join('user_students_relation as usr', 'usr.user_id = u.id', 'LEFT');
    $ci->db->where('usr.student_id', $student_id);
    $users = $ci->db->get()->result();

    $options = "<option value='0'>{$label}</option>";
    $options .= "<option value='2'>To Admin</option>";
    foreach ($users as $user) {
        $options .= '<option value="' . $user->id . '" ';
        $options .= ($user->id == $id) ? 'selected="selected"' : '';
        $options .= ">{$user->full_name} - {$user->role_name}</option>";
    }
    return $options;
}

function getDropDownUserList($id = 0, $label = '--Select Teacher--')
{
    $ci = &get_instance();

    $ci->db->select('u.id, CONCAT(u.first_name," ", u.last_name) as full_name');
    $ci->db->select('r.role_name');
    $ci->db->where_not_in('u.role_id', [1, 7]);
//    $ci->db->where('u.role_id', 2);
    $ci->db->from('users as u');
    $ci->db->join('roles as r', 'u.role_id = r.id', 'LEFT');
    $users = $ci->db->get()->result();

    $options = "<option value='0'>{$label}</option>";
    foreach ($users as $user) {
        $options .= '<option value="' . $user->id . '" ';
        $options .= ($user->id == $id) ? 'selected="selected"' : '';
        $options .= ">{$user->full_name} - {$user->role_name}</option>";
    }
    return $options;
}
