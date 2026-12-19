<?php
require __DIR__."/bootstrap.php";
if (!isset($resume)) { $resume=true; }
header('Cache-Control: no-store');
$current = current_application();
$sample = !$current;
$data = $current ?? ['name'=>'Rahul Kumar','dob'=>'2006-06-15','gender'=>'Male','email'=>'student@example.com','phone'=>'9876543210','address'=>'Bengaluru, Karnataka','course1'=>'CSE','course2'=>'ISE','sslc_marks'=>550,'sslc_total'=>625,'sslc_percentage'=>88,'puc_marks'=>510,'puc_total'=>600,'puc_percentage'=>85,'objective'=>'To pursue engineering and develop practical technology skills.','skills'=>'HTML, CSS, problem solving','languages'=>'English, Kannada','interests'=>'Reading, coding and sports'];

function field($label,$key){global $data; echo '<dt>'.e($label).'</dt><dd>'.e(($data[$key]??'')!==''?$data[$key]:'Not provided').'</dd>';}
$title=$resume?'Student Academic Resume':'Student Bio-Data';
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?=e($title)?></title><link rel="stylesheet" href="style.css"></head><body><header><h1><?=e($title)?></h1><nav><a href="index.php">Home</a><a href="resume.php">Resume</a><a href="biodata.php">Bio-Data</a><a href="apply.php">Apply Online</a></nav></header><main>
<p class="notice"><?= $sample?'Sample profile — fictional details for demonstration. Submit an application to display your own profile.':'Submitted student profile — visible in your current browser session.' ?></p>
<section class="profile-head"><?php if($sample): ?><div class="avatar" aria-label="Sample avatar">RK</div><?php else: ?><img class="avatar" src="photo.php" alt="Student photograph"><?php endif; ?><div><h2><?=e($data['name'])?></h2><p>Engineering applicant · <?=e($data['course1'])?></p></div></section>
<?php if($resume): ?><h2>Career objective</h2><p><?=e(($data['objective']??'')?:'Not provided')?></p><h2>Academic qualifications</h2><div class="table-wrap"><table><thead><tr><th>Qualification</th><th>Obtained</th><th>Maximum</th><th>Percentage</th></tr></thead><tbody><?php foreach(['sslc'=>'SSLC','puc'=>'PUC'] as $k=>$label): ?><tr><td><?=e($label)?></td><td><?=e($data[$k.'_marks'])?></td><td><?=e($data[$k.'_total'])?></td><td><?=number_format($data[$k.'_percentage'],2)?>%</td></tr><?php endforeach; ?></tbody></table></div><h2>Skills and course preferences</h2><dl><?php field('Skills','skills');field('First preference','course1');field('Second preference','course2'); ?></dl><?php else: ?><h2>Personal information</h2><dl><?php foreach(['name'=>'Full name','dob'=>'Date of birth','gender'=>'Gender','address'=>'Address','languages'=>'Languages known','interests'=>'Hobbies and interests'] as $k=>$label)field($label,$k); ?></dl><?php endif; ?><h2>Contact information</h2><dl><?php field('Email','email');field('Mobile','phone'); ?></dl><a class="button" href="apply.php">Apply online</a> <button onclick="window.print()">Print profile</button></main></body></html>
