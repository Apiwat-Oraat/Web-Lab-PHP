<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['employee']) && is_array($_POST['employee'])) {
        $employees_data = $_POST['employee'];

        echo "<h1>ผลการคำนวณค่าจ้างพนักงาน</h1>";
        echo "<pre>"; 

        foreach ($employees_data as $index => $employee) {
           
            $name = htmlspecialchars($employee['name'] ?? 'ไม่ระบุชื่อ'); 
            
           
            $hoursWorked = filter_var($employee['hoursWorked'] ?? 0, FILTER_VALIDATE_INT);

         
            if ($hoursWorked === false || $hoursWorked < 0) {
                echo "<p><strong>พนักงานคนที่ " . ($index + 1) . ": " . $name . "</strong> - ข้อมูลชั่วโมงทำงานไม่ถูกต้อง หรือไม่เป็นจำนวนเต็มบวก</p>";
                echo "<hr>";
                continue; 
            }

            $salary = 0; 

            echo "<h3>พนักงานคนที่ " . ($index + 1) . ": " . $name . "</h3>";
            echo "ชื่อพนักงาน : {$name} <br>";
            echo "จำนวนชั่วโมงที่ทำงาน : {$hoursWorked} ชั่วโมง<br>";

            if ($hoursWorked <= 8) {
                $salary = $hoursWorked * 50; // ค่าจ้างต่อชั่วโมง 50 บาท
                echo "ค่าจ้าง : " . number_format($salary, 2) . " บาท<br>";
            } else if ($hoursWorked > 8 && $hoursWorked <= 12) {
                $salary = (8 * 50) + (($hoursWorked - 8) * 20);
                echo "ค่าจ้าง : " . number_format($salary, 2) . " บาท<br>";
            } else if ($hoursWorked > 12 && $hoursWorked < 20) {
                $salary = (8 * 50) + (4 * 20) + (($hoursWorked - 12) * 10);
                echo "ค่าจ้าง : " . number_format($salary, 2) . " บาท<br>";
            } else { 
                echo "แจ้งฝ่ายบุคคลให้เรียกพนักงานมาสอบสวน<br>";
            }
            echo "<hr>"; 
        }
        echo "</pre>"; 
   
    }
} else {
    
    echo "<h1>การเข้าถึงไม่ถูกต้อง</h1>";
    echo "<p>กรุณาส่งข้อมูลผ่านฟอร์ม.</p>";
}
?>