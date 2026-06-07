<?php
require_once 'config.php';

echo "<!DOCTYPE html>
<html lang='ar' dir='rtl'>
<head>
    <meta charset='UTF-8'>
    <title>استيراد مباشر للأسئلة</title>
    <style>
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        .container { max-width: 900px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        h1 { color: #333; margin-bottom: 20px; }
        .btn { background: #4CAF50; color: white; padding: 15px 30px; border: none; cursor: pointer; font-size: 16px; border-radius: 5px; margin: 10px 5px; }
        .btn:hover { background: #45a049; }
        .btn-danger { background: #f44336; }
        .message { padding: 15px; margin: 15px 0; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .error { background: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: right; }
        th { background: #f0f0f0; font-weight: bold; }
        .progress { width: 100%; background: #f0f0f0; border-radius: 5px; margin: 10px 0; }
        .progress-bar { height: 30px; background: #4CAF50; border-radius: 5px; text-align: center; line-height: 30px; color: white; }
    </style>
</head>
<body>
<div class='container'>
    <h1>🚀 استيراد الأسئلة المباشر</h1>
    <p>هذه الطريقة تستورد 200 سؤال (50 لكل قسم) مباشرة بدون الحاجة لملفات CSV</p>";

if (isset($_POST['import'])) {
    $conn = getDBConnection();
    
    // حذف الأسئلة القديمة
    $conn->query("TRUNCATE TABLE questions");
    echo "<div class='message success'>🗑️ تم حذف الأسئلة القديمة</div>";
    
    $categories_imported = 0;
    $total_imported = 0;
    
    // استيراد الأسئلة
    $questions = getAllQuestions();
    
    foreach ($questions as $category => $category_data) {
        echo "<h3>📂 استيراد: {$category_data['name']}</h3>";
        echo "<div class='progress'><div class='progress-bar' style='width: 0%' id='progress-$category'>0%</div></div>";
        
        $imported = 0;
        foreach ($category_data['questions'] as $q) {
            $stmt = $conn->prepare("INSERT INTO questions (category, question_text, option_a, option_b, option_c, option_d, correct_answer, difficulty) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssss", 
                $category_data['name'],
                $q[0], $q[1], $q[2], $q[3], $q[4], $q[5], $q[6]
            );
            
            if ($stmt->execute()) {
                $imported++;
                $total_imported++;
            }
            $stmt->close();
        }
        
        echo "<script>document.getElementById('progress-$category').style.width='100%'; document.getElementById('progress-$category').textContent='100%';</script>";
        echo "<div class='message success'>✅ تم استيراد $imported سؤال</div>";
        $categories_imported++;
    }
    
    $conn->close();
    
    echo "<div class='message success' style='font-size: 1.2em; font-weight: bold;'>
            🎉 تم الانتهاء! استيراد $total_imported سؤال من $categories_imported قسم
          </div>";
    
    // عرض الإحصائيات
    displayStats();
}

echo "
    <form method='POST'>
        <button type='submit' name='import' class='btn'>🚀 بدء الاستيراد الآن</button>
    </form>
</div>
</body>
</html>";

function getAllQuestions() {
    return [
        'cs' => [
            'name' => 'Computer Science',
            'questions' => [
                ["Which data structure uses LIFO?", "Queue", "Stack", "List", "Tree", "b", "easy"],
                ["What is time complexity of binary search?", "O(n)", "O(log n)", "O(n²)", "O(1)", "b", "medium"],
                ["What is an algorithm?", "A program", "Step-by-step procedure", "A language", "A variable", "b", "easy"],
                ["What does OOP stand for?", "Object Oriented Programming", "Open Operating Protocol", "Original Output", "Optimal Operation", "a", "easy"],
                ["What is a variable?", "Something varies", "Storage location", "A constant", "A function", "b", "easy"],
                ["What is a function?", "Math operation", "Reusable code block", "A variable", "A loop", "b", "easy"],
                ["What is recursion?", "Repeating code", "Function calling itself", "Loop structure", "Iteration", "b", "medium"],
                ["What is an array?", "A container", "Collection of elements", "A variable", "A function", "b", "easy"],
                ["What is linked list?", "Connected links", "Sequence of nodes", "Array type", "List structure", "b", "medium"],
                ["What is binary tree?", "Two trees", "Tree with max 2 children", "Tree structure", "Binary data", "b", "medium"],
                ["What is sorting?", "Organizing", "Arranging in order", "Finding items", "Searching", "b", "easy"],
                ["What is hash table?", "Table structure", "Key-value structure", "Hash function", "Table hash", "b", "medium"],
                ["What is Big O notation?", "Large O", "Complexity measure", "Big operation", "Notation system", "b", "medium"],
                ["What is pointer?", "Pointing device", "Variable storing address", "Arrow symbol", "Pointer type", "b", "medium"],
                ["What is inheritance?", "Getting property", "Class deriving", "Inheriting code", "Property transfer", "b", "medium"],
                ["What is polymorphism?", "Many forms", "Multiple implementations", "Form variation", "Poly structure", "b", "medium"],
                ["What is encapsulation?", "Wrapping data", "Hiding details", "Capsule structure", "Data wrap", "b", "medium"],
                ["What is compiler?", "Code compiler", "Translates to machine code", "Compilation tool", "Program", "b", "medium"],
                ["What is interpreter?", "Code reader", "Executes line by line", "Interpretation tool", "Program", "b", "medium"],
                ["What is debugging?", "Bug removal", "Finding errors", "Debug process", "Bug fixing", "b", "easy"],
                ["What is loop?", "Circular code", "Repeating block", "Loop structure", "Repetition", "b", "easy"],
                ["What is conditional?", "Condition code", "Decision structure", "If statement", "Logic", "b", "easy"],
                ["What is boolean?", "True/False", "Logic data type", "Boolean logic", "Binary value", "b", "easy"],
                ["What is string?", "Text rope", "Character sequence", "String type", "Text data", "b", "easy"],
                ["What is integer?", "Whole number", "Numeric type", "Number type", "Integer value", "b", "easy"],
                ["What is float?", "Floating number", "Decimal type", "Float type", "Decimal data", "b", "easy"],
                ["What is class?", "Classroom", "Object blueprint", "Class structure", "Object type", "b", "easy"],
                ["What is object?", "Physical item", "Class instance", "Object type", "Instance", "b", "easy"],
                ["What is method?", "Way of doing", "Function in class", "Method type", "Function", "b", "easy"],
                ["What is abstraction?", "Making abstract", "Hiding complexity", "Abstract concept", "Hiding", "b", "medium"],
                ["What is database query?", "Question", "Request for data", "Query command", "Data request", "b", "easy"],
                ["What is version control?", "Control versions", "Managing changes", "Version management", "Code control", "b", "medium"],
                ["What is Git?", "Getting code", "Version control system", "Code manager", "Git system", "b", "medium"],
                ["What is API?", "Application Programming Interface", "Automated Integration", "Processing Interface", "Protocol Index", "a", "medium"],
                ["What is JSON?", "JavaScript Object Notation", "Java System Network", "JSON format", "Object notation", "a", "medium"],
                ["What is XML?", "eXtensible Markup Language", "Extra Markup", "XML format", "Markup language", "a", "medium"],
                ["What is REST API?", "Restful API", "Web service architecture", "REST protocol", "API type", "b", "medium"],
                ["What is HTTP?", "HyperText Transfer Protocol", "High Transfer Protocol", "HTTP protocol", "Transfer protocol", "a", "easy"],
                ["What is HTTPS?", "Secure HTTP", "HTTP with encryption", "HTTPS protocol", "Secure protocol", "b", "easy"],
                ["What is web server?", "Server on web", "Hosts websites", "Web hosting", "Server type", "b", "easy"],
                ["What is client-server?", "Architecture type", "Computing model", "Server design", "Client model", "b", "medium"],
                ["What is cloud computing?", "Computing in clouds", "Internet computing", "Cloud service", "Remote computing", "b", "medium"],
                ["What is machine learning?", "Machine teaching", "AI learning from data", "Learning machines", "ML algorithm", "b", "hard"],
                ["What is AI?", "Fake intelligence", "Mimicking human intelligence", "AI system", "Intelligent machines", "b", "medium"],
                ["What is neural network?", "Network of neurons", "ML brain model", "Neural system", "Network model", "b", "hard"],
                ["What is data structure?", "Structured data", "Organizing data", "Data organization", "Structure type", "b", "easy"],
                ["What is software engineering?", "Engineering software", "Systematic development", "Software design", "Engineering process", "b", "medium"],
                ["What is agile?", "Being agile", "Iterative development", "Agile process", "Development method", "b", "medium"],
                ["What is DevOps?", "Development Operations", "Combining Dev Ops", "DevOps practice", "Operations development", "b", "medium"],
                ["What is CI?", "Always integrating", "Merging code frequently", "Integration process", "CI practice", "b", "medium"]
            ]
        ],
        'is' => [
            'name' => 'Information Systems',
            'questions' => [
                ["What is ERP primary purpose?", "Finance only", "Supply chain only", "CRM only", "Integrate all processes", "d", "medium"],
                ["What does MIS stand for?", "Management Information System", "Multiple Input System", "Modern Internet", "Manual Integration", "a", "easy"],
                ["What is NOT IS component?", "Hardware", "Software", "Data", "Electricity", "d", "easy"],
                ["Business Intelligence goal?", "Reduce costs", "Data-driven decisions", "Increase sales", "Hire employees", "b", "medium"],
                ["What does CRM stand for?", "Customer Relationship Management", "Central Resource", "Computer Risk", "Corporate Records", "a", "easy"],
                ["Most common database model?", "Hierarchical", "Network", "Relational", "Object-oriented", "c", "medium"],
                ["What is data warehousing?", "Physical storage", "Centralized repository", "Cloud backup", "Data deletion", "b", "medium"],
                ["Purpose of data mining?", "Delete data", "Discover patterns", "Store data", "Encrypt data", "b", "medium"],
                ["What does SQL stand for?", "System Query", "Structured Query Language", "Simple Question", "Standard Quality", "b", "easy"],
                ["What is cloud computing?", "Weather prediction", "On-demand resources", "Local storage", "Manual processing", "b", "medium"],
                ["Big Data characterized by?", "Volume Velocity Variety", "Speed Size Style", "Cost Quality Time", "People Process Technology", "a", "medium"],
                ["Database main purpose?", "Run programs", "Store manage data", "Connect networks", "Process images", "b", "easy"],
                ["What does DBMS stand for?", "Data Base Management System", "Digital Business Module", "Dynamic Backup Mode", "Data Block Memory", "a", "easy"],
                ["What is normalization?", "Making normal", "Reduce redundancy", "Increase size", "Delete data", "b", "medium"],
                ["What is primary key?", "Main password", "Unique identifier", "First column", "Encryption key", "b", "medium"],
                ["What is data integrity?", "Data honesty", "Accuracy consistency", "Data size", "Data speed", "b", "medium"],
                ["What is foreign key?", "External password", "Link between tables", "Deleted key", "Backup key", "b", "medium"],
                ["What is OLAP?", "Online Analytical Processing", "Offline Application", "Open Logic Analysis", "Optimal Learning", "a", "hard"],
                ["What is ETL?", "Extract Transform Load", "Encode Transfer Link", "Execute Test Launch", "Evaluate Track Log", "a", "medium"],
                ["What is metadata?", "Large data", "Data about data", "Deleted data", "Meta information", "b", "medium"],
                ["What is data redundancy?", "Unique data", "Duplicate data", "Missing data", "Encrypted data", "b", "easy"],
                ["What is data mart?", "Shopping", "Subset of warehouse", "Data market", "Storage unit", "b", "medium"],
                ["What is BPM?", "Fashion modeling", "Visualizing workflows", "Building models", "Process management", "b", "medium"],
                ["What is system integration?", "Math integration", "Connecting systems", "Installation", "Deletion", "b", "medium"],
                ["What is EA?", "Building design", "IT infrastructure blueprint", "Company structure", "Software design", "b", "medium"],
                ["What is change management?", "Money exchange", "Managing changes", "System updates", "Password changes", "b", "medium"],
                ["What is IT governance?", "Government IT", "IT management framework", "IT laws", "IT security", "b", "medium"],
                ["What is BI dashboard?", "Car dashboard", "Visual key metrics", "Control panel", "System settings", "b", "easy"],
                ["What is data visualization?", "Seeing data", "Graphical representation", "Data display", "Virtual data", "b", "easy"],
                ["What is KPI?", "Key Password", "Key Performance Indicator", "Knowledge Processing", "Kernel Process", "b", "medium"],
                ["ERP implementation?", "Installing", "Full deployment", "Programming", "Design", "b", "medium"],
                ["What is SCM?", "Chain stores", "Managing goods flow", "Supply ordering", "Chain manufacturing", "b", "medium"],
                ["Inventory management?", "Making lists", "Tracking stock", "Counting items", "Storage", "b", "medium"],
                ["Workflow automation?", "Automatic work", "Automating processes", "Work scheduling", "Flow control", "b", "medium"],
                ["System analysis?", "Analyzing", "Studying requirements", "Testing", "Design", "b", "medium"],
                ["Feasibility study?", "Study possibility", "Analyzing viability", "Learning", "Study methods", "b", "medium"],
                ["Requirements gathering?", "Collecting needs", "Identifying requirements", "Gathering data", "Analysis", "b", "medium"],
                ["System design?", "Designing", "Planning architecture", "Drawing", "Creation", "b", "medium"],
                ["Prototyping?", "Making types", "Creating model", "Testing", "Design", "b", "medium"],
                ["User acceptance testing?", "User approval", "Testing by users", "Accepting", "Testing", "b", "medium"],
                ["System maintenance?", "Cleaning", "Ongoing support", "Repair", "Schedule", "b", "medium"],
                ["Data backup?", "Backing up", "Copying for recovery", "Storage", "Plan", "b", "easy"],
                ["Disaster recovery?", "Response", "Restoring after failure", "Planning", "Management", "b", "medium"],
                ["Business continuity?", "Continuing", "Maintaining operations", "Planning", "Management", "b", "medium"],
                ["Information security?", "Security info", "Protecting assets", "Systems", "Protection", "b", "medium"],
                ["Access control?", "Controlling", "Managing permissions", "Management", "Systems", "b", "medium"],
                ["Audit trail?", "Walking", "Record of activities", "Path", "Management", "b", "medium"],
                ["Compliance?", "Being compliant", "Adhering to regulations", "Rules", "Following", "b", "medium"],
                ["IT strategy?", "Planning", "Long-term planning", "Tactics", "Development", "b", "medium"],
                ["Digital transformation?", "Going digital", "Integrating technology", "Conversion", "Process", "b", "medium"]
            ]
        ],
        'cyber' => [
            'name' => 'Cyber Security',
            'questions' => [
                ["What is DDoS?", "Data Denial", "Distributed Denial of Service", "Direct Data", "Digital Denial", "b", "medium"],
                ["What is encryption?", "Writing code", "Converting to secure format", "Encrypting", "Security", "b", "medium"],
                ["What is firewall?", "Wall of fire", "Network security system", "Fire protection", "Security wall", "b", "easy"],
                ["What is malware?", "Bad software", "Malicious software", "Virus type", "Harmful program", "b", "easy"],
                ["What is phishing?", "Going fishing", "Fraudulent stealing", "Email scam", "Attack", "b", "medium"],
                ["What is VPN?", "Virtual Private Network", "Very Private", "VPN connection", "Private network", "a", "medium"],
                ["Two-factor authentication?", "Two passwords", "Additional security", "Double login", "2FA method", "b", "medium"],
                ["What is virus?", "Illness", "Replicating program", "Virus type", "Harmful code", "b", "easy"],
                ["What is trojan?", "Greek horse", "Disguised malware", "Trojan virus", "Hidden malware", "b", "medium"],
                ["What is ransomware?", "Money software", "Demanding payment", "Ransom virus", "Payment malware", "b", "medium"],
                ["Social engineering?", "Engineering society", "Manipulating people", "Social attack", "Human hacking", "b", "medium"],
                ["Penetration testing?", "Testing", "Simulated attack", "Pen testing", "Security testing", "b", "medium"],
                ["Security vulnerability?", "Weak point", "Exploitable weakness", "Vulnerability", "Security gap", "b", "medium"],
                ["SSL/TLS?", "Secure Socket Layer", "Encryption protocols", "SSL protocol", "Security layer", "b", "medium"],
                ["Digital certificate?", "Online certificate", "Electronic verification", "Digital ID", "Certificate", "b", "medium"],
                ["Intrusion detection?", "Detecting", "Monitoring threats", "IDS system", "Detection", "b", "medium"],
                ["Honeypot?", "Sweet trap", "Decoy system", "Honey system", "Trap", "b", "medium"],
                ["Zero-day exploit?", "Day zero", "Unknown vulnerability", "Zero day bug", "New exploit", "b", "hard"],
                ["Botnet?", "Robot network", "Infected devices", "Bot system", "Network bots", "b", "medium"],
                ["Cryptography?", "Secret writing", "Secure communication", "Crypto method", "Encryption science", "b", "medium"],
                ["Hash function?", "Hash code", "One-way encryption", "Hash method", "Function", "b", "medium"],
                ["Authentication?", "Being authentic", "Verifying identity", "Auth process", "Identity check", "b", "easy"],
                ["Authorization?", "Giving permission", "Granting access", "Access control", "Permission", "b", "easy"],
                ["Access control list?", "Control list", "Resource permissions", "ACL system", "Access list", "b", "medium"],
                ["Security policy?", "Policy rules", "Security guidelines", "Security rules", "Policy", "b", "medium"],
                ["Incident response?", "Responding", "Handling breaches", "Response plan", "Incident handling", "b", "medium"],
                ["Risk assessment?", "Assessing", "Evaluating threats", "Risk analysis", "Threat evaluation", "b", "medium"],
                ["Security audit?", "Auditing", "Examining security", "Audit process", "Security review", "b", "medium"],
                ["Data loss prevention?", "Preventing loss", "Protecting data", "DLP system", "Loss prevention", "b", "medium"],
                ["Endpoint security?", "End protection", "Securing devices", "Endpoint protection", "Device security", "b", "medium"],
                ["Network segmentation?", "Dividing", "Splitting network", "Network division", "Segmentation", "b", "medium"],
                ["Security token?", "Token device", "Authentication device", "Token system", "Security device", "b", "medium"],
                ["Biometric authentication?", "Body auth", "Using physical traits", "Biometric system", "Bio auth", "b", "medium"],
                ["Security breach?", "Breaking", "Unauthorized access", "Breach incident", "Security violation", "b", "easy"],
                ["Backdoor?", "Back entrance", "Hidden access", "Secret entry", "Backdoor access", "b", "medium"],
                ["Spyware?", "Spy software", "Monitoring software", "Spying program", "Monitoring", "b", "medium"],
                ["Adware?", "Ad software", "Unwanted ads", "Advertising program", "Ad display", "b", "easy"],
                ["Keylogger?", "Key recorder", "Records keystrokes", "Logging keys", "Keystroke recorder", "b", "medium"],
                ["Rootkit?", "Root access", "Hidden malware", "Root malware", "Kit program", "b", "hard"],
                ["SQL injection?", "Database attack", "Malicious SQL", "SQL attack", "Injection attack", "b", "medium"],
                ["Cross-site scripting?", "Script crossing", "Injecting scripts", "XSS attack", "Script injection", "b", "medium"],
                ["Man-in-middle attack?", "Middle person", "Intercepting communications", "MITM attack", "Interception", "b", "medium"],
                ["Brute force attack?", "Forcing", "Trying combinations", "Password attack", "Force method", "b", "medium"],
                ["Password hashing?", "Hash password", "One-way encryption", "Password protection", "Hash method", "b", "medium"],
                ["Multi-factor authentication?", "Many factors", "Multiple verification", "MFA system", "Multiple auth", "b", "medium"],
                ["Security token device?", "Token device", "Physical auth device", "Token system", "Auth token", "b", "medium"],
                ["SIEM?", "Security Information Event Management", "Security monitoring", "SIEM tool", "Event management", "a", "hard"],
                ["Threat intelligence?", "Threat info", "Information about threats", "Intelligence data", "Threat data", "b", "medium"],
                ["Security awareness?", "Being aware", "Education about security", "Awareness training", "Security knowledge", "b", "easy"],
                ["Security framework?", "Framework", "Security guidelines", "Security model", "Framework system", "b", "medium"]
            ]
        ],
        'medical' => [
            'name' => 'Medical Systems',
            'questions' => [
                ["What is EHR?", "Electronic Health Record", "Emergency Health", "External Health", "Electronic Hospital", "a", "easy"],
                ["What is PACS?", "Patient Access", "Picture Archiving Communication System", "Pharmacy Automated", "Patient Administrative", "b", "medium"],
                ["Telemedicine?", "Phone medicine", "Remote healthcare", "Television medicine", "Tele health", "b", "medium"],
                ["What is HIPAA?", "Health Insurance Portability Accountability Act", "Hospital Information Privacy", "Healthcare Integration", "Health Information Protection", "a", "medium"],
                ["Health information system?", "System for health", "Managing healthcare data", "Hospital system", "Medical database", "b", "medium"],
                ["Clinical decision support?", "Supporting", "Computer aiding diagnosis", "Clinical help", "Decision tool", "b", "medium"],
                ["Medical imaging?", "Taking pictures", "Creating visual representations", "Medical photos", "Imaging process", "b", "medium"],
                ["What is EMR?", "Electronic Medical Record", "Emergency Medical", "Electronic Medicine", "Emergency Medical Room", "a", "easy"],
                ["Patient portal?", "Hospital entrance", "Online health records access", "Patient gateway", "Portal system", "b", "medium"],
                ["Health informatics?", "Health information", "IT in healthcare", "Medical IT", "Healthcare data", "b", "medium"],
                ["Medical database?", "Database medicine", "Storing patient info", "Medical storage", "Health database", "b", "easy"],
                ["What is HL7?", "Health Level Seven", "Healthcare data standard", "Hospital Level", "Health Layer", "b", "medium"],
                ["What is DICOM?", "Digital Imaging Communications Medicine", "Medical imaging standard", "Digital Communication", "Image standard", "b", "medium"],
                ["m-Health?", "Mobile Health", "Healthcare via mobile", "Medicine Health", "Mobile medicine", "b", "medium"],
                ["Clinical workflow?", "Work process", "Patient care procedures", "Clinical process", "Workflow system", "b", "medium"],
                ["Healthcare interoperability?", "Working together", "Systems exchanging data", "Compatible systems", "System integration", "b", "medium"],
                ["Prescription system?", "Writing", "Electronic prescribing", "Prescription software", "Medicine system", "b", "medium"],
                ["Laboratory information system?", "Lab system", "Managing lab data", "Laboratory software", "Lab database", "b", "medium"],
                ["Radiology information system?", "Radiology system", "Managing radiology", "X-ray system", "Radiology software", "b", "medium"],
                ["Pharmacy information system?", "Pharmacy system", "Managing pharmacy", "Medicine system", "Pharmacy software", "b", "medium"],
                ["Patient monitoring?", "Watching", "Tracking vitals", "Monitoring system", "Patient tracking", "b", "medium"],
                ["Medical billing?", "Hospital bills", "Processing payments", "Billing system", "Medical charges", "b", "easy"],
                ["Health analytics?", "Analyzing health", "Examining data", "Medical analysis", "Health data study", "b", "medium"],
                ["Population health management?", "Managing population", "Improving community health", "Population care", "Health management", "b", "medium"],
                ["Clinical trial management?", "Trial management", "Managing research", "Clinical research", "Trial system", "b", "medium"],
                ["Medical coding?", "Coding medicine", "Standardizing data", "Medical codes", "Coding system", "b", "medium"],
                ["What is ICD?", "International Classification Diseases", "Medical coding system", "Disease codes", "Classification", "b", "medium"],
                ["What is CPT?", "Current Procedural Terminology", "Medical procedure codes", "Procedure terms", "Medical codes", "b", "medium"],
                ["Health data privacy?", "Private data", "Protecting patient info", "Data privacy", "Health security", "b", "medium"],
                ["Medical device integration?", "Device connection", "Connecting equipment", "Device integration", "Equipment connection", "b", "medium"],
                ["Remote patient monitoring?", "Distant monitoring", "Tracking remotely", "Remote tracking", "Patient monitoring", "b", "medium"],
                ["Clinical documentation?", "Medical records", "Recording care", "Clinical notes", "Documentation", "b", "easy"],
                ["Medication management?", "Managing medicine", "Tracking medication", "Medicine management", "Drug tracking", "b", "medium"],
                ["Healthcare compliance?", "Following rules", "Adhering to regulations", "Medical compliance", "Rule following", "b", "medium"],
                ["Patient safety?", "Keeping safe", "Preventing errors", "Safety measures", "Patient protection", "b", "medium"],
                ["Quality assurance healthcare?", "Quality check", "Ensuring standards", "Quality control", "Healthcare quality", "b", "medium"],
                ["Medical informatics?", "Medical information", "IT in medical practice", "Healthcare IT", "Medical technology", "b", "medium"],
                ["Nursing informatics?", "Nursing IT", "IT supporting nursing", "Nurse technology", "Nursing systems", "b", "medium"],
                ["Public health informatics?", "Public health IT", "IT for population health", "Community health IT", "Public systems", "b", "medium"],
                ["Dental informatics?", "Dental IT", "IT in dental practice", "Dentistry technology", "Dental systems", "b", "medium"],
                ["Genomic data?", "Gene information", "Genetic information", "DNA data", "Genomic information", "b", "medium"],
                ["Precision medicine?", "Exact medicine", "Personalized treatment", "Precise treatment", "Individual care", "b", "hard"],
                ["Clinical pathway?", "Medical path", "Standardized care", "Treatment plan", "Care pathway", "b", "medium"],
                ["Healthcare analytics?", "Analyzing care", "Using data decisions", "Medical analysis", "Care analytics", "b", "medium"],
                ["Medical device software?", "Device programs", "Software in devices", "Medical software", "Device systems", "b", "medium"],
                ["Telehealth?", "Distance health", "Remote healthcare", "Tele medicine", "Remote care", "b", "medium"],
                ["Health information exchange?", "Sharing data", "Electronic sharing", "Information exchange", "Health sharing", "b", "medium"],
                ["Patient engagement?", "Engaging patients", "Involving in care", "Patient participation", "Patient involvement", "b", "medium"],
                ["Care coordination?", "Coordinating", "Organizing care", "Care management", "Coordination system", "b", "medium"],
                ["Outcome measurement?", "Measuring results", "Evaluating results", "Outcome tracking", "Result measurement", "b", "medium"]
            ]
        ]
    ];
}

function displayStats() {
    $conn = getDBConnection();
    $result = $conn->query("SELECT category, COUNT(*) as count FROM questions GROUP BY category");
    
    echo "<h3>📊 الإحصائيات النهائية:</h3>";
    
echo "<table>
        <tr>
            <th>التخصص</th>
            <th>عدد الأسئلة</th>
            <th>الحالة</th>
        </tr>";
    
$total = 0;
while($row = $result->fetch_assoc()) {
    $count = $row['count'];
    $total += $count;
    echo "<tr>
            <td>{$row['category']}</td>
            <td>{$count}</td>
            <td><span style='color:green'>✅ متاح</span></td>
          </tr>";
}

echo "<tr style='font-weight:bold; background:#f0f0f0'>
        <td>المجموع</td>
        <td>{$total}</td>
        <td>🎉 مكتمل</td>
      </tr>";
echo "</table>";

// التحقق من المستخدمين
$users_result = $conn->query("SELECT COUNT(*) as user_count FROM users");
$users_row = $users_result->fetch_assoc();
echo "<div style='margin-top:20px; padding:15px; background:#e3f2fd; border-radius:5px'>
        <strong>👥 المستخدمون:</strong> {$users_row['user_count']} مستخدم مسجل
      </div>";

// روابط مفيدة
echo "<div style='margin-top:30px;'>
        <h4>🔗 روابط سريعة:</h4>
        <a href='index.html' style='background:#4CAF50; color:white; padding:10px 20px; text-decoration:none; border-radius:5px; margin:5px; display:inline-block'>🏠 الصفحة الرئيسية</a>
        <a href='../api/test.php' style='background:#2196F3; color:white; padding:10px 20px; text-decoration:none; border-radius:5px; margin:5px; display:inline-block'>🔧 اختبار API</a>
        <a href='http://localhost/phpmyadmin' target='_blank' style='background:#FF9800; color:white; padding:10px 20px; text-decoration:none; border-radius:5px; margin:5px; display:inline-block'>📊 phpMyAdmin</a>
      </div>";

$conn->close();}
?>

