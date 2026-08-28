<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Course Curriculum - {{COURSE_NAME}}</title>
    <style>
        @page { margin: 80px 50px; }
        body { font-family: DejaVu Sans, Helvetica, Arial, sans-serif; font-size: 10pt; color: #333; }
        .footer { position: fixed; bottom: -60px; left: 0px; right: 0px; height: 50px; text-align: center; border-top: 1px solid #ddd; padding-top: 10px; font-size: 9pt; }
        .footer .page:after { content: counter(page); }
        .footer-text { float: left; width: 60%; text-align: left; }
        .page-number { float: right; width: 30%; text-align: right; }
        .course-title-main { font-size: 16pt; font-weight: bold; color: #0d3b4e; margin-bottom: 20px; }
        .section-heading { font-size: 11pt; font-weight: bold; margin-top: 20px; margin-bottom: 8px; }
        ul { padding-left: 20px; margin-top: 0; }
        li { margin-bottom: 5px; }
        p { margin-top: 0; line-height: 1.5; }
        .meta-info { margin-bottom: 20px; }
        .meta-info p { margin: 2px 0; }
        .section-content { margin-bottom: 15px; }
    </style>
</head>
<body>

    <div class="footer">
        <span class="footer-text">ADEPT TRAINING CENTER &nbsp; &nbsp; ADEPT CURRICULUM DEVELOPMENT</span>
        <span class="page-number">Page <span class="page"></span></span>
    </div>

    <h1 class="course-title-main">Course Title: {{COURSE_NAME}}</h1>

    <div class="meta-info">
        <p><strong>Duration:</strong> {{DURATION_DAYS}} Days</p>
        <p><strong>Course Goal:</strong> {{COURSE_GOAL}}</p>
        <p><strong>Core Focus:</strong> {{CORE_FOCUS}}</p>
    </div>

    <div class="section-content"><h2 class="section-heading">Learning Objectives:</h2>{{LEARNING_OBJECTIVES}}</div>
    <div class="section-content"><h2 class="section-heading">Target Audience:</h2>{{TARGET_AUDIENCE}}</div>
    <div class="section-content"><h2 class="section-heading">Prerequisites:</h2>{{PREREQUISITES}}</div>
    <div class="section-content"><h2 class="section-heading">Teaching Methodology:</h2>{{TEACHING_METHODOLOGY}}</div>
    <div class="section-content"><h2 class="section-heading">Materials Provided:</h2>{{MATERIALS_PROVIDED}}</div>

    <div style="page-break-before: always;"></div>

    <div class="section-content">
        <h2 class="section-heading">Detailed Day-by-Day Curriculum</h2>
        {{DAY_BY_DAY_CURRICULUM}}
    </div>

</body>
</html>