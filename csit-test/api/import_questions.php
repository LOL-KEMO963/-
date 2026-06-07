<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

require_once 'config.php';

function importQuestionsFromCSV($file_path, $category) {
    $conn = getDBConnection();
    
    if (!file_exists($file_path)) {
        echo "<div class='message error'>❌ الملف غير موجود: $file_path</div>";
        return;
    }
    
    if (($handle = fopen($file_path, "r")) !== FALSE) {
        $imported = 0;
        $skipped = 0;
        $errors = [];
        
        // قراءة السطر الأول (العناوين)
        $headers = fgetcsv($handle);
        $line_number = 1;
        
        echo "<div class='message'>📂 معالجة الملف: $file_path</div>";
        
        while (($data = fgetcsv($handle, 2000, ",")) !== FALSE) {
            $line_number++;
            
            // تخطي الصفوف الفارغة
            if (count(array_filter($data)) === 0) {
                continue;
            }
            
            // توقع تنسيق: السؤال، خيار أ، خيار ب، خيار ج، خيار د، الجواب الصحيح، الصعوبة
            if (count($data) < 6) {
                $errors[] = "السطر $line_number: بيانات ناقصة";
                $skipped++;
                continue;
            }
            
            $question_text = trim($data[0]);
            $option_a = trim($data[1]);
            $option_b = trim($data[2]);
            $option_c = trim($data[3]);
            $option_d = trim($data[4]);
            $correct_answer = strtolower(trim($data[5]));
            $difficulty = isset($data[6]) ? strtolower(trim($data[6])) : 'medium';
            
            // التحقق من البيانات
            if (empty($question_text)) {
                $errors[] = "السطر $line_number: سؤال فارغ";
                $skipped++;
                continue;
            }
            
            if (empty($option_a) || empty($option_b) || empty($option_c) || empty($option_d)) {
                $errors[] = "السطر $line_number: خيارات ناقصة";
                $skipped++;
                continue;
            }
            
            // التأكد من أن الجواب الصحيح هو a, b, c, أو d
            if (!in_array($correct_answer, ['a', 'b', 'c', 'd'])) {
                $errors[] = "السطر $line_number: جواب صحيح غير صحيح ($correct_answer)، تم تعيين 'a' افتراضياً";
                $correct_answer = 'a';
            }
            
            // التأكد من الصعوبة
            if (!in_array($difficulty, ['easy', 'medium', 'hard'])) {
                $difficulty = 'medium';
            }
            
            // إدراج السؤال
            $stmt = $conn->prepare("INSERT INTO questions (category, question_text, option_a, option_b, option_c, option_d, correct_answer, difficulty) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssss", $category, $question_text, $option_a, $option_b, $option_c, $option_d, $correct_answer, $difficulty);
            
            if ($stmt->execute()) {
                $imported++;
            } else {
                $errors[] = "السطر $line_number: فشل الإدراج - " . $stmt->error;
                $skipped++;
            }
            $stmt->close();
        }
        
        fclose($handle);
        $conn->close();
        
        echo "<div class='message success'>✅ تم استيراد <strong>$imported</strong> سؤالاً في فئة '<strong>$category</strong>'</div>";
        
        if ($skipped > 0) {
            echo "<div class='message error'>⚠️ تم تخطي <strong>$skipped</strong> سؤال</div>";
        }
        
        if (!empty($errors)) {
            echo "<div class='message error'><strong>أخطاء:</strong><ul>";
            foreach (array_slice($errors, 0, 10) as $error) {
                echo "<li>$error</li>";
            }
            if (count($errors) > 10) {
                echo "<li>... و " . (count($errors) - 10) . " خطأ آخر</li>";
            }
            echo "</ul></div>";
        }
        
    } else {
        echo "<div class='message error'>❌ فشل فتح الملف: $file_path</div>";
    }
}

function clearAllQuestions() {
    $conn = getDBConnection();
    $conn->query("TRUNCATE TABLE questions");
    $conn->close();
    echo "<div class='message success'>🗑️ تم حذف جميع الأسئلة</div>";
}

// معالجة الطلبات
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['import'])) {
        echo "<h2>📥 جاري الاستيراد...</h2>";
        
        $files = [
            'Information Systems' => '<questions_data>information_systems.csv',
            'Computer Science' => 'questions_data/computer_science.csv',
            'Cyber Security' => 'questions_data/cybersecurity.csv',
            'Medical Systems' => 'questions_data/medical_systems.csv'
        ];
        
        foreach ($files as $category => $file_path) {
            importQuestionsFromCSV($file_path, $category);
            echo "<hr>";
        }
        
        // عرض إحصائيات
        $conn = getDBConnection();
        $result = $conn->query("SELECT category, COUNT(*) as count FROM questions GROUP BY category");
        
        echo "<h3>📊 إحصائيات قاعدة البيانات:</h3>";
        echo "<table style='width:100%; border-collapse: collapse;'>";
        echo "<tr style='background: #f0f0f0;'><th style='padding:10px; border:1px solid #ddd;'>الفئة</th><th style='padding:10px; border:1px solid #ddd;'>عدد الأسئلة</th></tr>";
        
        $total = 0;
        while ($row = $result->fetch_assoc()) {
            echo "<tr><td style='padding:10px; border:1px solid #ddd;'>{$row['category']}</td><td style='padding:10px; border:1px solid #ddd; text-align:center;'>{$row['count']}</td></tr>";
            $total += $row['count'];
        }
        
        echo "<tr style='background: #e8f5e9; font-weight:bold;'><td style='padding:10px; border:1px solid #ddd;'>المجموع</td><td style='padding:10px; border:1px solid #ddd; text-align:center;'>$total</td></tr>";
        echo "</table>";
        
        $conn->close();
        
    } elseif (isset($_POST['clear'])) {
        clearAllQuestions();
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>استيراد الأسئلة - CSIT Admission Test</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .container { 
            max-width: 900px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 2em;
        }
        
        h2 {
            color: #555;
            margin: 20px 0;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 1.1em;
        }
        
        .instructions {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
            border-right: 4px solid #667eea;
        }
        
        .instructions h3 {
            color: #667eea;
            margin-bottom: 15px;
        }
        
        .instructions ul {
            margin-right: 20px;
            line-height: 1.8;
        }
        
        .instructions ul li {
            margin-bottom: 8px;
        }
        
        .format-box {
            background: #fff3cd;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
            border: 1px solid #ffc107;
        }
        
        .format-box strong {
            color: #856404;
        }
        
        .btn { 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white; 
            padding: 12px 30px; 
            border: none; 
            cursor: pointer;
            font-size: 16px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-left: 10px;
        }
        
        .btn:hover { 
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }
        
        .btn-danger:hover {
            box-shadow: 0 5px 20px rgba(245, 87, 108, 0.4);
        }
        
        .message { 
            margin: 15px 0;
            padding: 15px 20px;
            border-radius: 8px;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(20px); }
            to { opacity: 1; transform: translateX(0); }
        }
        
        .success { 
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error { 
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .warning {
            background: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        
        .button-group {
            display: flex;
            gap: 10px;
            margin: 20px 0;
        }
        
        hr {
            margin: 20px 0;
            border: none;
            border-top: 1px solid #ddd;
        }
        
        table {
            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .file-status {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin: 20px 0;
        }
        
        .file-card {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border: 2px solid #e9ecef;
        }
        
        .file-card.exists {
            border-color: #28a745;
            background: #d4edda;
        }
        
        .file-card.missing {
            border-color: #dc3545;
            background: #f8d7da;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📥 استيراد الأسئلة من ملفات CSV</h1>
        <p class="subtitle">نظام استيراد الأسئلة لاختبار القبول في علوم الحاسوب</p>
        
        <div class="instructions">
            <h3>📋 التعليمات:</h3>
            <ol>
                <li>تأكد من وجود مجلد <code>questions_data</code> في نفس مجلد ملفات PHP</li>
                <li>ضع ملفات CSV في المجلد بالأسماء التالية:</li>
            </ol>
            
            <div class="file-status">
                <?php
                $files = [
                    'information_systems.csv' => 'Information Systems',
                    'computer_science.csv' => 'Computer Science',
                    'cybersecurity.csv' => 'Cyber Security',
                    'medical_systems.csv' => 'Medical Systems'
                ];
                
                foreach ($files as $filename => $category) {
                    $path = "questions_data/$filename";
                    $exists = file_exists($path);
                    $class = $exists ? 'exists' : 'missing';
                    $icon = $exists ? '✅' : '❌';
                    
                    echo "<div class='file-card $class'>";
                    echo "<div><strong>$icon $category</strong></div>";
                    echo "<div style='font-size:0.9em; margin-top:5px;'>$filename</div>";
                    echo "</div>";
                }
                ?>
            </div>
            
            <div class="format-box">
                <strong>📝 تنسيق ملف CSV المطلوب:</strong><br>
                السطر الأول: عناوين (سيتم تجاهلها)<br>
                الأسطر التالية: <code>سؤال, خيار أ, خيار ب, خيار ج, خيار د, الجواب الصحيح (a/b/c/d), الصعوبة (easy/medium/hard)</code>
            </div>
        </div>
        
        <form method="POST">
            <div class="button-group">
                <button type="submit" name="import" class="btn">🚀 بدء الاستيراد</button>
                <button type="submit" name="clear" class="btn btn-danger" onclick="return confirm('هل أنت متأكد من حذف جميع الأسئلة؟')">🗑️ حذف جميع الأسئلة</button>
            </div>
        </form>
        
        <?php
        // عرض إحصائيات حالية
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $conn = getDBConnection();
            $result = $conn->query("SELECT category, COUNT(*) as count FROM questions GROUP BY category");
            
            if ($result->num_rows > 0) {
                echo "<h3>📊 الأسئلة الحالية في قاعدة البيانات:</h3>";
                echo "<table style='width:100%; border-collapse: collapse;'>";
                echo "<tr style='background: #f0f0f0;'><th style='padding:10px; border:1px solid #ddd;'>الفئة</th><th style='padding:10px; border:1px solid #ddd;'>عدد الأسئلة</th></tr>";
                
                $total = 0;
                while ($row = $result->fetch_assoc()) {
                    echo "<tr><td style='padding:10px; border:1px solid #ddd;'>{$row['category']}</td><td style='padding:10px; border:1px solid #ddd; text-align:center;'>{$row['count']}</td></tr>";
                    $total += $row['count'];
                }
                
                echo "<tr style='background: #e8f5e9; font-weight:bold;'><td style='padding:10px; border:1px solid #ddd;'>المجموع</td><td style='padding:10px; border:1px solid #ddd; text-align:center;'>$total</td></tr>";
                echo "</table>";
            } else {
                echo "<div class='message warning'>⚠️ لا توجد أسئلة في قاعدة البيانات حالياً</div>";
            }
            
            $conn->close();
        }
        ?>
    </div>
</body>
</html>