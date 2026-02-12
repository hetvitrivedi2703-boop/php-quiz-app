<?php
// Questions Array
$questions = [
    1 => [
        "question" => "What does PHP stand for?",
        "options" => [
            "A" => "Personal Home Page",
            "B" => "Private Home Page",
            "C" => "Preprocessor Home Page",
            "D" => "Programming Home Page"
        ],
        "answer" => "A"
    ],
    2 => [
        "question" => "Which symbol is used to start a PHP variable?",
        "options" => [
            "A" => "#",
            "B" => "$",
            "C" => "@",
            "D" => "&"
        ],
        "answer" => "B"
    ],
    3 => [
        "question" => "Which function is used to print output in PHP?",
        "options" => [
            "A" => "echo",
            "B" => "print_r",
            "C" => "printf",
            "D" => "All of the above"
        ],
        "answer" => "D"
    ],
    4 => [
        "question" => "PHP files have extension?",
        "options" => [
            "A" => ".html",
            "B" => ".xml",
            "C" => ".php",
            "D" => ".js"
        ],
        "answer" => "C"
    ],
       5 => [
    "question" => "Which function is used to start a session in PHP?",
    "options" => [
        "A" => "start_session()",
        "B" => "session_start()",
        "C" => "begin_session()",
        "D" => "open_session()"
    ],
    "answer" => "B"
],
    6 => [
        "question" => "Which loop is used when number of iterations is known?",
        "options" => [
            "A" => "for",
            "B" => "while",
            "C" => "do-while",
            "D" => "foreach"
        ],
        "answer" => "A"
    ],
    7 => [
        "question" => "Which operator is used for comparison?",
        "options" => [
            "A" => "=",
            "B" => "==",
            "C" => "!=",
            "D" => "Both B and C"
        ],
        "answer" => "D"
    ],
    8 => [
        "question" => "Which function counts elements in an array?",
        "options" => [
            "A" => "count()",
            "B" => "size()",
            "C" => "length()",
            "D" => "total()"
        ],
        "answer" => "A"
    ],
    9 => [
        "question" => "Which keyword is used for conditional statement?",
        "options" => [
            "A" => "loop",
            "B" => "if",
            "C" => "switch",
            "D" => "Both B and C"
        ],
        "answer" => "D"
    ],
    10 => [
        "question" => "Which function is used to include files?",
        "options" => [
            "A" => "add()",
            "B" => "include()",
            "C" => "attach()",
            "D" => "connect()"
        ],
        "answer" => "B"
    ],
    11 => [
        "question" => "Which of the following is a PHP data type?",
        "options" => [
            "A" => "String",
            "B" => "Integer",
            "C" => "Boolean",
            "D" => "All of the above"
        ],
        "answer" => "D"
    ],
    12 => [
        "question" => "Which symbol ends a PHP statement?",
        "options" => [
            "A" => ".",
            "B" => ":",
            "C" => ";",
            "D" => ","
        ],
        "answer" => "C"
    ],
    13 => [
    "question" => "Which function is used to check whether a variable is set in PHP?",
    "options" => [
        "A" => "check()",
        "B" => "isset()",
        "C" => "empty()",
        "D" => "set()"
    ],
    "answer" => "B"
],
   14 => [
    "question" => "Which of the following is a correct way to write a PHP comment?",
    "options" => [
        "A" => "// This is a comment",
        "B" => "<!-- Comment -->",
        "C" => "#include comment",
        "D" => "** comment **"
    ],
    "answer" => "A"
],
    15 => [
        "question" => "Which function is used to connect MySQL?",
        "options" => [
            "A" => "mysqli_connect()",
            "B" => "mysql_open()",
            "C" => "db_connect()",
            "D" => "connect_db()"
        ],
        "answer" => "A"
    ],
    16 => [
        "question" => "Which loop works best with arrays?",
        "options" => [
            "A" => "for",
            "B" => "while",
            "C" => "foreach",
            "D" => "loop"
        ],
        "answer" => "C"
    ],
    17 => [
        "question" => "Which function is used to redirect?",
        "options" => [
            "A" => "redirect()",
            "B" => "header()",
            "C" => "move()",
            "D" => "goto()"
        ],
        "answer" => "B"
    ],
    18 => [
        "question" => "Which operator is used for concatenation?",
        "options" => [
            "A" => "+",
            "B" => ".",
            "C" => "&",
            "D" => "*"
        ],
        "answer" => "B"
    ],
    19 => [
        "question" => "PHP runs on which side?",
        "options" => [
            "A" => "Client Side",
            "B" => "Server Side",
            "C" => "Browser",
            "D" => "None"
        ],
        "answer" => "B"
    ],
    20 => [
        "question" => "Which function checks data type?",
        "options" => [
            "A" => "check()",
            "B" => "gettype()",
            "C" => "datatype()",
            "D" => "typeof()"
        ],
        "answer" => "B"
    ]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Quiz Application</title>
</head>
<body>

<h2>PHP Quiz (20 Questions)</h2>

<form method="post" action="result.php">

<?php foreach ($questions as $number => $q): ?>
    <p><strong>Q<?php echo $number; ?>: <?php echo $q['question']; ?></strong></p>

    <?php foreach ($q['options'] as $key => $option): ?>
        <input type="radio" name="answers[<?php echo $number; ?>]" value="<?php echo $key; ?>" required>
        <?php echo $key . ". " . $option; ?><br>
    <?php endforeach; ?>

    <br>
<?php endforeach; ?>

<input type="submit" value="Submit Quiz">

</form>

</body>
</html>
