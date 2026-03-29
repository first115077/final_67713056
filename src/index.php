<?php require_once 'config/db.php'; ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ระบบจัดการสมาชิก - [รหัสนักศึกษา]</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-5xl mx-auto bg-white p-8 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-6 border-b pb-4">👥 ระบบจัดการข้อมูลสมาชิก</h1>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8 bg-blue-50 p-4 rounded">
            <input type="hidden" id="edit_id">
            <input type="text" id="member_id" placeholder="รหัสนักศึกษา" class="p-2 border rounded">
            <input type="text" id="fullname" placeholder="ชื่อ-นามสกุล" class="p-2 border rounded">
            <input type="text" id="faculty" placeholder="คณะ" class="p-2 border rounded">
            <button onclick="saveMember()" id="btn-save" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">เพิ่มข้อมูล</button>
        </div>

        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-800 text-white">
                    <th class="p-3">รหัส</th>
                    <th class="p-3">ชื่อ-นามสกุล</th>
                    <th class="p-3">คณะ</th>
                    <th class="p-3 text-center">จัดการ</th>
                </tr>
            </thead>
            <tbody id="member-table">
                <?php
                $stmt = $pdo->query("SELECT * FROM members ORDER BY id DESC");
                while ($row = $stmt->fetch()) {
                    echo "<tr class='border-b hover:bg-gray-50'>
                        <td class='p-3'>{$row['member_id']}</td>
                        <td class='p-3'>{$row['fullname']}</td>
                        <td class='p-3'>{$row['faculty']}</td>
                        <td class='p-3 text-center'>
                            <button onclick='editMember(".json_encode($row).")' class='text-blue-500 mr-2'>แก้ไข</button>
                            <button onclick='deleteMember({$row['id']})' class='text-red-500'>ลบ</button>
                        </td>
                    </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
    function saveMember() {
        const id = $('#edit_id').val();
        const action = id ? 'update' : 'insert';
        
        $.post('action/member_action.php', {
            action: action,
            id: id,
            member_id: $('#member_id').val(),
            fullname: $('#fullname').val(),
            faculty: $('#faculty').val()
        }, function(res) {
            if(res === 'success') location.reload();
        });
    }

    function editMember(data) {
        $('#edit_id').val(data.id);
        $('#member_id').val(data.member_id);
        $('#fullname').val(data.fullname);
        $('#faculty').val(data.faculty);
        $('#btn-save').text('อัปเดตข้อมูล').addClass('bg-orange-500');
    }

    function deleteMember(id) {
        swal({
            title: "ยืนยันการลบ?",
            text: "ข้อมูลนี้จะหายไปจากระบบทันที",
            icon: "warning",
            buttons: true,
            dangerMode: true,
        }).then((willDelete) => {
            if (willDelete) {
                $.post('action/member_action.php', { action: 'delete', id: id }, function(res) {
                    if(res === 'success') location.reload();
                });
            }
        });
    }
    </script>
</body>
</html>