<div class="ep-body">
    <div class="ep-shade"></div>
    <?php echo sidebar_links($active); ?>
    <div class="ep-content">
        <div class="ep-content-inner">
            <?php
            if(in_array($this->uri->segment(1), ['mock', 'study-plan', 'scenario-practice'])) {
                $this->load->view('frontend/beta');
            }
            ?>
            <div class="content-box">
                <?php if ($active): // the dashboard shows both in its welcome banner ?>
                <div class="ep-student-line">
                    <div><span class="ep-hi">Hi,</span> <?= html_escape(getStudentLastName()); ?></div>
                    <div>SID: <?= showStudentID(); ?></div>
                </div>
                <?php endif; ?>
