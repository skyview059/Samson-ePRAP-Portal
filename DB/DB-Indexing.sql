/**
 * Author:  Khairul Azam
 * Created: May 1, 2022
 */

ALTER TABLE `countries` ADD INDEX(`parent_id`);
ALTER TABLE `countries` ADD INDEX(`type`);
ALTER TABLE `countries` ADD INDEX(`status`);


ALTER TABLE `courses` ADD INDEX(`category_id`);
ALTER TABLE `courses` ADD INDEX(`status`);

ALTER TABLE `course_booked` ADD INDEX(`course_id`);

ALTER TABLE `students` ADD INDEX(`number_type`);
ALTER TABLE `students` ADD INDEX(`gmc_number`);
ALTER TABLE `students` ADD INDEX(`email`);
ALTER TABLE `students` ADD INDEX(`country_id`);
ALTER TABLE `students` ADD INDEX(`present_country_id`);

ALTER TABLE `students` ADD INDEX(`gender`);
ALTER TABLE `students` ADD INDEX(`status`);
ALTER TABLE `students` ADD INDEX(`verified`);


ALTER TABLE `student_job_profile` ADD INDEX(`student_id`);
ALTER TABLE `student_job_profile` ADD INDEX(`job_interested`);

ALTER TABLE `student_job_specialty_rel` ADD INDEX(`student_id`, `specialty_id`);


ALTER TABLE `student_logs` ADD INDEX(`student_id`);

ALTER TABLE `course_dates` ADD INDEX(`course_id`);

ALTER TABLE `scenario_relations` ADD INDEX(`exam_schedule_id`, `scenario_id`);
ALTER TABLE `scenario_to_assessors` ADD INDEX(`scenario_rel_id`, `assessor_id`);
ALTER TABLE `course_payments` ADD INDEX(`student_id`);
ALTER TABLE `ethnicities` ADD INDEX(`category`);


ALTER TABLE `exam_schedules` ADD INDEX(`exam_status`);

ALTER TABLE `files` ADD INDEX(`status`);

ALTER TABLE `whatsapp_link_relations` ADD INDEX(`rel_table`, `rel_id`);


-- Scenario practice listing (scenario-practice/exam/view|practice): per-item status/practice_id lookups
-- Without this, each lookup scans the whole table; page drops from ~10.7s to ~2.3s locally (2026-12-05)
ALTER TABLE `scenario_topics_items_students` ADD INDEX `idx_student_item` (`student_id`, `scenario_topics_items_id`, `id`);

-- 2026-12-05 performance pass (timed on local copy, before -> after)
-- Composite versions; if a single-column index listed above already exists on the same leading column, drop it first or skip.
ALTER TABLE `course_booked` ADD INDEX `idx_course_date` (`course_date_id`);                       -- booking dates seat count: 296ms -> 2ms
ALTER TABLE `course_booked` ADD INDEX `idx_course_type_status` (`course_id`, `type`, `status`);    -- purchase status checks: 6ms -> 2ms
ALTER TABLE `course_payments` ADD INDEX `idx_student_status` (`student_id`, `status`);            -- student's paid bookings: 21ms -> 0.4ms
ALTER TABLE `student_logs` ADD INDEX `idx_student_id` (`student_id`, `id`);                       -- last login / login history
ALTER TABLE `student_logs` ADD INDEX `idx_login_logout` (`login_time`, `logout_time`);            -- header "Online" count: 77ms -> 24ms (1ms if onlineStudentCount() uses login_time >= NOW() - INTERVAL 3 HOUR)
ALTER TABLE `student_progressions` ADD INDEX `idx_student_progression` (`student_id`, `progression_id`); -- 9ms -> 0.8ms
ALTER TABLE `student_job_profile` ADD INDEX `idx_student` (`student_id`);                         -- 10ms -> 0.6ms
ALTER TABLE `scenario_to_assessors` ADD INDEX `idx_rel_assessor` (`scenario_rel_id`, `assessor_id`); -- 15ms -> 0.5ms
ALTER TABLE `scenario_relations` ADD INDEX `idx_schedule_scenario` (`exam_schedule_id`, `scenario_id`); -- 20ms -> 0.5ms
