<?php
require_once __DIR__ . '/../config/db.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] !== 'student') {
    header("Location: ../login.php");
    exit();
}

$user = $_SESSION['user_name'];

include '../includes/header.php';
?>

<div class="container" style="margin-top: 40px; margin-bottom: 40px;">
    <div class="card shadow">
        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0">🗓️ الجدول الدراسي الأسبوعي</h3>
            <button onclick="window.print()" class="btn btn-light btn-sm">🖨️ طباعة الجدول</button>
        </div>
        <div class="card-body">
            
            <div class="alert alert-warning text-center">
                ملاحظة: هذا الجدول مؤقت وقد يخضع للتغيير من قبل إدارة المدرسة.
            </div>

            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle h-100">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th width="15%">اليوم / الحصة</th>
                            <th width="14%">الأولى<br><small>7:30 - 8:15</small></th>
                            <th width="14%">الثانية<br><small>8:15 - 9:00</small></th>
                            <th width="14%">الثالثة<br><small>9:00 - 9:45</small></th>
                            <th width="14%" class="bg-secondary">فسحة<br><small>9:45 - 10:15</small></th>
                            <th width="14%">الرابعة<br><small>10:15 - 11:00</small></th>
                            <th width="15%">الخامسة<br><small>11:00 - 11:45</small></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th class="table-active">الأحد</th>
                            <td>الرياضيات</td>
                            <td>لغة عربية</td>
                            <td>علوم</td>
                            <td class="bg-light" rowspan="5" style="vertical-align: middle; font-weight: bold; color: #777;">فـــســـحـــة</td>
                            <td>إنجليزي</td>
                            <td>قرآن كريم</td>
                        </tr>
                        <tr>
                            <th class="table-active">الاثنين</th>
                            <td>علوم</td>
                            <td>رياضيات</td>
                            <td>فنية</td>
                            <td>لغة عربية</td>
                            <td>إنجليزي</td>
                        </tr>
                        <tr>
                            <th class="table-active">الثلاثاء</th>
                            <td>قرآن كريم</td>
                            <td>لغة عربية</td>
                            <td>رياضيات</td>
                            <td>رياضة</td>
                            <td>علوم</td>
                        </tr>
                        <tr>
                            <th class="table-active">الأربعاء</th>
                            <td>إنجليزي</td>
                            <td>حاسب آلي</td>
                            <td>لغة عربية</td>
                            <td>رياضيات</td>
                            <td>حديث</td>
                        </tr>
                        <tr>
                            <th class="table-active">الخميس</th>
                            <td>نشاط</td>
                            <td>علوم</td>
                            <td>توحيد</td>
                            <td>لغة عربية</td>
                            <td>رياضة</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-4 text-center">
                <a href="../student_dashboard.php" class="btn btn-secondary">عودة للرئيسية</a>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        header, footer, .btn, .alert { display: none; }
        .card { box-shadow: none; border: none; }
    }
</style>

<?php include '../includes/footer.php'; ?>
