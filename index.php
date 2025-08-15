<?php

include './inc/db.php';
include './inc/form.php';
include './inc/select.php';
include './inc/db_close.php';
?>

<?php include_once './parts/header.php'; ?>


<div class="position-relative overflow-hidden p-3 p-md-5 m-md-3 text-center bg-light">
    <div class="col-md-5 p-lg-5 mx-auto my-5">
        <img src="./images/smiling-young-man-illustration_1308-174669.avif">
        <h1 class="display-4 fw-normal">اربح مع نور</h1>
        <p class="lead fw-normal">باقي علي فتح التسجيل للسحب علي ربح نسخة مجانية من برنامج</p>
        <h3 id="countdown"></h3>

    </div>

    <div class="container">
        <h3>للدخول في السحب اتبع ما يلي</h3>
        <ul class="list-group list-group-flush">
            <li class="list-group-item">تابع اابث المباشر علي صفحتي علي فيسبوك بالتاريخ المذكور أعلاه</li>
            <li class="list-group-item">سأقوم ببث مباشر لمدة ساعة عبارة عن أسئلة أجوبة حرة للجميع</li>
            <li class="list-group-item">خلال فترة الساعة سيتم فتح صفحة التسجيل هنا حيث ستقوم بتسجيل أسمك وإيميلك</li>
            <li class="list-group-item">بنهاية البث سيتم إختيار أسم واحد من قاعدة البيانات بشكل عشوائي</li>
            <li class="list-group-item">الرابح سيحصل علي نسخة مجانية من برنامج </li>
        </ul>
    </div>
</div>




<div class="container">
    <div class="position-relative text-center">
        <div class="col-md-5 p-lg-5 mx-auto my-5">
            <form id="registerForm" action=" <?php $_SERVER['PHP_SELF'] ?>" method="POST">
                <h3>الرجاء إدخل معلوماتك</h3>
                <div class="mb-3">
                    <label for="firstName" class="form-label">الإسم الأول</label>
                    <input type="text" name="firstname" id="firstName" class="form-control" value="<?php echo $firstname ?>">
                    <div class="form-text error"><?php echo $errors['firstNameError'] ?></div>
                </div>

                <div class="mb-3">
                    <label for="lastName" class="form-label">الاسم الاخير</label>
                    <input type="text" name="lastname" id="lastName" class="form-control" value="<?php echo $lastname ?>">
                    <div class="form-text error"><?php echo $errors['lastNameError'] ?></div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">البريد الالكتروني</label>
                    <input type="text" name="email" id="email" class="form-control" value="<?php echo $email ?>">
                    <div class="form-text error"><?php echo $errors['emailError'] ?></div>
                </div>

                <button type="submit" name="submit" class="btn btn-primary">إرسال المعلومات</button>
            </form>
        </div>
    </div>

    <div class="d-grid gap-2 col-6 mx-auto my-5">
        <!-- <h3 id="countdown"></h3> -->
        <p id="announcement">
            <!-- 📢 سيتم الإعلان عن الرابح يوم 5 ديسمبر 2025 الساعة 3:37 مساءً -->
        </p>
    </div>

    <div class="loader-con">
        <div id="loader">
            <canvas id="circularLoader" width="200" height="200"></canvas>
        </div>
    </div>

    <!-- Button trigger modal -->
    <div class="d-grid gap-2 col-6 mx-auto my-5">
        <button type="button" id="winner" class="btn btn-primary">
            إختيار الرابح
        </button>
    </div>

   

    <!-- Modal -->
    <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">الرابح في المسابقة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <?php foreach ($users as $user): ?>
                        <h1 class="display-3 text-center modal-title" id="modalLabel"> <?php echo htmlspecialchars($user['firstname']) . ' ' . htmlspecialchars($user['lastname']) ?> </h1>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>



    <!-- <div id="cards" class="row mb-5 pd-5">


    <div class="col-sm-6">
        <div class="card my-2 bg-light">
            <div class="card-body">
                <h5 class="card-title"> </h5>
                <p class="card-text"> <?php echo htmlspecialchars($user['email']) ?> </p>
            </div>
        </div>
    </div>
</div> -->


    <?php include './parts/footer.php'; ?>