<?php
/**
 * Rich Course Lecture Content & Metadata Provider
 * MukeshSahu Learning Platform
 */

declare(strict_types=1);

/**
 * Returns structured metadata, objectives, code samples, commands, and resources for a lecture.
 */
function get_lecture_rich_content(array $lecture, array $course, ?array $module): array
{
    $lectureId = (int)$lecture['id'];
    $lectureTitle = (string)$lecture['title'];
    $lectureDesc = (string)($lecture['description'] ?? '');
    $courseCategory = (string)($course['category_name'] ?? '');

    // Default repository and community URLs
    $githubUrl = function_exists('get_setting') ? get_setting('social_github', 'https://github.com/mukesh2sahu') : 'https://github.com/mukesh2sahu';
    $communityUrl = APP_URL . '/contact';

    // Tailored library of rich metadata by lecture ID
    $library = [
        // Course 1: Core PHP & MySQL
        1 => [
            'summary' => "Master the complete environment setup for PHP 8 and Apache. You'll understand the web server request-response lifecycle, configure critical php.ini parameters, explore document root directory structures, and execute your first dynamic PHP script with clean standards.",
            'objectives' => [
                "Understand the Apache/Nginx web server request-response lifecycle with PHP 8",
                "Install & configure XAMPP on Windows, document root (htdocs), and virtual hosts",
                "Configure essential php.ini settings: display_errors, memory_limit, and timezone",
                "Create, serve, and debug your first procedural PHP script on localhost"
            ],
            'commands' => [
                "php -v",
                "php -S localhost:8000",
                "php -m"
            ],
            'code_filename' => '01_environment_check.php',
            'code' => "<?php\ndeclare(strict_types=1);\n\n/**\n * 01_environment_check.php\n * Verify PHP runtime configuration and web server parameters\n */\n\necho \"<h1>Welcome to MukeshSahu Learning Platform</h1>\\n\";\necho \"<p><strong>PHP Version:</strong> \" . PHP_VERSION . \"</p>\\n\";\necho \"<p><strong>Server Software:</strong> \" . htmlspecialchars(\$_SERVER['SERVER_SOFTWARE'] ?? 'PHP CLI') . \"</p>\\n\";\necho \"<p><strong>Document Root:</strong> \" . htmlspecialchars(\$_SERVER['DOCUMENT_ROOT'] ?? __DIR__) . \"</p>\\n\";\n\n// Verify essential PHP extensions for modern web apps\n\$requiredExtensions = ['pdo', 'pdo_mysql', 'mbstring', 'curl', 'openssl'];\necho \"<h3>Extensions Verification:</h3>\\n<ul>\\n\";\nforeach (\$requiredExtensions as \$ext) {\n    \$status = extension_loaded(\$ext) ? '✅ Enabled' : '❌ Missing';\n    echo \"  <li><strong>\" . htmlspecialchars(\$ext) . \":</strong> \$status</li>\\n\";\n}\necho \"</ul>\\n\";\n",
            'tags' => ['PHP 8.2+', 'XAMPP', 'Apache', 'Localhost', 'Environment Setup'],
            'resources' => [
                ['title' => 'Official PHP 8 Manual', 'url' => 'https://www.php.net/manual/en/', 'icon' => 'fa-solid fa-book', 'description' => 'Comprehensive language reference, built-in functions, and configuration manual.'],
                ['title' => 'Apache Friends (XAMPP)', 'url' => 'https://www.apachefriends.org/', 'icon' => 'fa-solid fa-server', 'description' => 'Cross-platform Apache distribution containing MariaDB, PHP, and Perl.'],
                ['title' => 'PHP The Right Way', 'url' => 'https://phptherightway.com/', 'icon' => 'fa-solid fa-compass', 'description' => 'Quick reference for PHP standards, dependency management, and best practices.'],
                ['title' => 'Lecture Source Code Repository', 'url' => $githubUrl, 'icon' => 'fa-brands fa-github', 'description' => 'Clone exercises, starter templates, and verified reference solutions.']
            ],
            'faqs' => [
                ['q' => 'Apache fails to start on Port 80 in XAMPP?', 'a' => 'Port 80 may be occupied by Windows World Wide Web Publishing Service (IIS), Skype, or VMware. In XAMPP Control Panel, click Apache Config -> httpd.conf and update Listen 80 to Listen 8080. Then navigate to http://localhost:8080/'],
                ['q' => 'Where do I place my PHP project files?', 'a' => 'Place all website folders inside C:\\xampp\\htdocs\\ (e.g. C:\\xampp\\htdocs\\my-app\\index.php). They are served directly at http://localhost/my-app/']
            ]
        ],
        2 => [
            'summary' => "Deep dive into scalar and compound data types in PHP 8. Understand how strict typing eliminates subtle runtime errors, master the null-safe (?->) and null-coalescing (??) operators, and write expressive conditionals using PHP 8's match expressions.",
            'objectives' => [
                "Enforce strict type checking across all files with declare(strict_types=1);",
                "Work with scalar types (int, float, string, bool) and associative dictionaries",
                "Leverage the null-coalescing operator (??) and null-safe operator (?->)",
                "Replace complex switch statements with modern, strict PHP 8 match expressions"
            ],
            'commands' => [
                "php -l 02_variables_match.php",
                "php 02_variables_match.php"
            ],
            'code_filename' => '02_variables_match.php',
            'code' => "<?php\ndeclare(strict_types=1);\n\n/**\n * 02_variables_match.php\n * Demonstrating strict types, null-safe operators, and match expressions\n */\n\nfunction getUserDashboard(string \$role, ?int \$unreadAlerts): string {\n    \$alerts = \$unreadAlerts ?? 0;\n    \n    \$panel = match (\$role) {\n        'admin'      => 'Full Administrator Console with Platform Reports',\n        'instructor' => 'Course Management & Video Lecture Portal',\n        'student'    => 'Enrolled Courses & Skill Dashboard',\n        default      => 'Public Guest Catalog'\n    };\n\n    return sprintf(\"Role: %s | Panel: %s | Unread Alerts: %d\", strtoupper(\$role), \$panel, \$alerts);\n}\n\necho getUserDashboard('instructor', 4) . PHP_EOL;\necho getUserDashboard('student', null) . PHP_EOL;\n",
            'tags' => ['Strict Types', 'Variables', 'Match Expression', 'Control Flow', 'PHP 8'],
            'resources' => [
                ['title' => 'PHP Type Declarations', 'url' => 'https://www.php.net/manual/en/language.types.declarations.php', 'icon' => 'fa-solid fa-code', 'description' => 'Strict typing rules for arguments, return values, and properties.'],
                ['title' => 'Match Expression Syntax', 'url' => 'https://www.php.net/manual/en/control-structures.match.php', 'icon' => 'fa-solid fa-bolt', 'description' => 'Identity comparisons, expression returns, and multiple condition branches.'],
                ['title' => 'PHP Variables & Scope Guide', 'url' => 'https://www.php.net/manual/en/language.variables.php', 'icon' => 'fa-solid fa-book-open', 'description' => 'Deep dive into variable scopes, superglobals, and memory management.']
            ],
            'faqs' => [
                ['q' => 'Why should I always use declare(strict_types=1)?', 'a' => 'Strict typing forces PHP to throw a TypeError when argument or return types do not match, catching silent coercion bugs during development.']
            ]
        ],
        3 => [
            'summary' => "Learn why PDO is the industry standard for relational database operations in PHP. Configure secure DSN strings with utf8mb4 encoding, set exception modes, and build a reusable, robust database connection singleton.",
            'objectives' => [
                "Understand why PDO is preferred over deprecated mysql and procedural mysqli",
                "Construct clean Data Source Name (DSN) connection strings with utf8mb4 encoding",
                "Configure essential PDO attributes: ERRMODE_EXCEPTION and DEFAULT_FETCH_MODE",
                "Handle database connection exceptions gracefully with try/catch without leaking credentials"
            ],
            'commands' => [
                "mysql -u root -p -e \"SHOW DATABASES;\"",
                "php 03_pdo_connection.php"
            ],
            'code_filename' => '03_pdo_connection.php',
            'code' => "<?php\ndeclare(strict_types=1);\n\n/**\n * 03_pdo_connection.php\n * Production-ready PDO connection singleton with secure options\n */\n\nfunction getDatabaseConnection(): PDO {\n    static \$pdo = null;\n    if (\$pdo !== null) return \$pdo;\n\n    \$host = '127.0.0.1';\n    \$db   = 'mukeshsahu_db';\n    \$user = 'root';\n    \$pass = '';\n    \$charset = 'utf8mb4';\n\n    \$dsn = \"mysql:host=\$host;dbname=\$db;charset=\$charset\";\n    \$options = [\n        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,\n        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,\n        PDO::ATTR_EMULATE_PREPARES   => false,\n    ];\n\n    try {\n        \$pdo = new PDO(\$dsn, \$user, \$pass, \$options);\n        return \$pdo;\n    } catch (PDOException \$e) {\n        error_log(\"Database connection error: \" . \$e->getMessage());\n        throw new RuntimeException(\"Could not connect to the database service.\");\n    }\n}\n\n\$conn = getDatabaseConnection();\necho \"Connected successfully to MySQL version: \" . \$conn->getAttribute(PDO::ATTR_SERVER_VERSION);\n",
            'tags' => ['MySQL', 'PDO', 'DSN', 'Database Security', 'Singleton Pattern'],
            'resources' => [
                ['title' => 'PHP PDO Documentation', 'url' => 'https://www.php.net/manual/en/book.pdo.php', 'icon' => 'fa-solid fa-database', 'description' => 'Official PHP Data Objects documentation and driver options.'],
                ['title' => 'MySQL 8.0 Reference Manual', 'url' => 'https://dev.mysql.com/doc/refman/8.0/en/', 'icon' => 'fa-solid fa-table', 'description' => 'Official MySQL manual covering indexing, data types, and transactions.'],
                ['title' => 'OWASP Database Security Cheat Sheet', 'url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Database_Security_Cheat_Sheet.html', 'icon' => 'fa-solid fa-shield-halved', 'description' => 'Security guidelines for credential management and connection handling.']
            ],
            'faqs' => [
                ['q' => 'Why should ATTR_EMULATE_PREPARES be set to false?', 'a' => 'When false, PDO forces the MySQL database engine to parse and execute queries natively, ensuring parameters and instructions are strictly segregated and preventing SQL injection.']
            ]
        ],
        4 => [
            'summary' => "Step-by-step implementation of Create, Read, Update, and Delete operations using prepared statements. Learn named parameter binding, result pagination, and wrapping complex queries in atomic transactions.",
            'objectives' => [
                "Eliminate SQL injection risks 100% using parameterized prepared statements",
                "Execute parameterized INSERT, SELECT, UPDATE, and DELETE queries",
                "Utilize named placeholders (:id, :name) and type binding with bindValue()",
                "Wrap multi-table modifications in atomic transactions with beginTransaction() and commit()"
            ],
            'commands' => [
                "php 04_crud_operations.php"
            ],
            'code_filename' => '04_crud_operations.php',
            'code' => "<?php\ndeclare(strict_types=1);\n\n/**\n * 04_crud_operations.php\n * Secure CRUD operations using prepared statements and transactions\n */\n\n\$pdo = getDatabaseConnection();\n\n// 1. CREATE record with prepared statement\n\$stmt = \$pdo->prepare(\"\n    INSERT INTO users (role_id, full_name, email, password_hash, created_at) \n    VALUES (:role, :name, :email, :pass, NOW())\n\");\n\$stmt->execute([\n    ':role'  => 2,\n    ':name'  => 'Alice Developer',\n    ':email' => 'alice@example.com',\n    ':pass'  => password_hash('SecretPassword123', PASSWORD_BCRYPT)\n]);\n\$userId = (int)\$pdo->lastInsertId();\n\n// 2. READ with named parameters\n\$query = \$pdo->prepare(\"SELECT id, full_name, email, created_at FROM users WHERE id = :id LIMIT 1\");\n\$query->execute([':id' => \$userId]);\n\$user = \$query->fetch();\n\nprint_r(\$user);\n",
            'tags' => ['CRUD', 'Prepared Statements', 'SQL Injection', 'Transactions', 'PDO'],
            'resources' => [
                ['title' => 'Prepared Statements Reference', 'url' => 'https://www.php.net/manual/en/pdo.prepared-statements.php', 'icon' => 'fa-solid fa-shield-halved', 'description' => 'Learn how parameter binding safeguards applications against injection.'],
                ['title' => 'OWASP SQL Injection Defense', 'url' => 'https://cheatsheetseries.owasp.org/cheatsheets/SQL_Injection_Prevention_Cheat_Sheet.html', 'icon' => 'fa-solid fa-lock', 'description' => 'Industry security standards and best practices for secure querying.']
            ],
            'faqs' => [
                ['q' => 'Can SQL injection happen with prepared statements?', 'a' => 'No, provided you use parameter placeholders for all user-supplied data rather than concatenating user input directly into the SQL string.']
            ]
        ],
        5 => [
            'summary' => "Architect a production-grade authentication flow. Learn why legacy MD5 and SHA1 algorithms are obsolete, how to implement salted Bcrypt and Argon2id password hashing, and how to sanitize user input against XSS and injection.",
            'objectives' => [
                "Understand why cryptographic one-way hashing is required for credentials",
                "Generate high-entropy password hashes using password_hash() and Bcrypt",
                "Verify login attempts against timing attacks using password_verify()",
                "Sanitize and validate email and user inputs with filter_var()"
            ],
            'commands' => [
                "php -r \"echo password_hash('mySecretPass2026', PASSWORD_BCRYPT, ['cost' => 12]);\""
            ],
            'code_filename' => '05_password_auth.php',
            'code' => "<?php\ndeclare(strict_types=1);\n\n/**\n * 05_password_auth.php\n * Secure user registration and password verification\n */\n\nfunction registerUser(PDO \$pdo, string \$email, string \$rawPassword, string \$name): bool {\n    \$cleanEmail = filter_var(trim(\$email), FILTER_VALIDATE_EMAIL);\n    if (!\$cleanEmail) {\n        throw new InvalidArgumentException(\"Please provide a valid email address.\");\n    }\n\n    if (strlen(\$rawPassword) < 8) {\n        throw new InvalidArgumentException(\"Password must be at least 8 characters long.\");\n    }\n\n    // Hash securely using Bcrypt with cost factor 12\n    \$hashed = password_hash(\$rawPassword, PASSWORD_BCRYPT, ['cost' => 12]);\n\n    \$stmt = \$pdo->prepare(\"\n        INSERT INTO users (email, password_hash, full_name, created_at) \n        VALUES (:email, :hash, :name, NOW())\n    \");\n    return \$stmt->execute([\n        ':email' => \$cleanEmail,\n        ':hash'  => \$hashed,\n        ':name'  => htmlspecialchars(trim(\$name), ENT_QUOTES, 'UTF-8')\n    ]);\n}\n",
            'tags' => ['Authentication', 'Password Hashing', 'Bcrypt', 'Input Validation', 'Security'],
            'resources' => [
                ['title' => 'PHP Password Hashing API', 'url' => 'https://www.php.net/manual/en/ref.password.php', 'icon' => 'fa-solid fa-key', 'description' => 'Functions for generating, verifying, and rehashing secure passwords.'],
                ['title' => 'OWASP Authentication Cheat Sheet', 'url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Authentication_Cheat_Sheet.html', 'icon' => 'fa-solid fa-shield', 'description' => 'Industry standards for password length, hashing algorithms, and rate limiting.']
            ],
            'faqs' => [
                ['q' => 'Why should I never use md5() or sha1() for passwords?', 'a' => 'MD5 and SHA-1 are fast checksum algorithms with known collisions and can be cracked in seconds using modern GPUs and rainbow tables. Always use password_hash() with Bcrypt or Argon2id.']
            ]
        ],
        6 => [
            'summary' => "Protect your web application against session hijacking, session fixation, and Cross-Site Request Forgery (CSRF). Configure hardened cookie flags (HttpOnly, SameSite=Lax), regenerate session identifiers upon login, and validate CSRF tokens.",
            'objectives' => [
                "Configure hardened session cookie flags (HttpOnly, SameSite=Lax, Secure)",
                "Prevent Session Fixation attacks by invoking session_regenerate_id(true)",
                "Generate high-entropy CSRF tokens using bin2hex(random_bytes(32))",
                "Validate CSRF tokens on every state-changing POST and PUT request using hash_equals()"
            ],
            'commands' => [
                "curl -I http://localhost/mukeshsahu.in/"
            ],
            'code_filename' => '06_session_csrf.php',
            'code' => "<?php\ndeclare(strict_types=1);\n\n/**\n * 06_session_csrf.php\n * Hardened session initialization and CSRF defense helpers\n */\n\n// Initialize session with secure configuration\nsession_start([\n    'cookie_httponly' => true,\n    'cookie_secure'   => isset(\$_SERVER['HTTPS']) && \$_SERVER['HTTPS'] === 'on',\n    'cookie_samesite' => 'Lax',\n    'use_strict_mode' => true,\n]);\n\n// Generate CSRF Token\nfunction getCsrfToken(): string {\n    if (empty(\$_SESSION['csrf_token'])) {\n        \$_SESSION['csrf_token'] = bin2hex(random_bytes(32));\n    }\n    return \$_SESSION['csrf_token'];\n}\n\n// Validate CSRF Token securely against timing attacks\nfunction validateCsrfToken(?string \$token): bool {\n    if (!\$token || empty(\$_SESSION['csrf_token'])) {\n        return false;\n    }\n    return hash_equals(\$_SESSION['csrf_token'], \$token);\n}\n",
            'tags' => ['CSRF', 'Session Security', 'Cookies', 'HttpOnly', 'Web Defense'],
            'resources' => [
                ['title' => 'OWASP CSRF Prevention', 'url' => 'https://cheatsheetseries.owasp.org/cheatsheets/Cross-Site_Request_Forgery_Prevention_Cheat_Sheet.html', 'icon' => 'fa-solid fa-lock', 'description' => 'Definitive guide on anti-CSRF token verification and SameSite cookies.'],
                ['title' => 'PHP Session Configuration', 'url' => 'https://www.php.net/manual/en/session.configuration.php', 'icon' => 'fa-solid fa-sliders', 'description' => 'Official manual on cookie_httponly, cookie_samesite, and session lifecycles.']
            ],
            'faqs' => [
                ['q' => 'What is the purpose of the HttpOnly flag?', 'a' => 'HttpOnly prevents client-side JavaScript (e.g. document.cookie) from accessing the session cookie, neutralizing session cookie theft via Cross-Site Scripting (XSS).']
            ]
        ],

        // Course 2: Generative AI & LLMs
        7 => [
            'summary' => "Explore foundational principles of Large Language Models, tokenizer algorithms (BPE), contextual inference, and integrating with OpenAI and Google Gemini APIs using Python and REST clients.",
            'objectives' => [
                "Understand tokenization, context windows, and transformer architecture basics",
                "Configure API keys securely via environment variables (.env)",
                "Make structured inference calls using OpenAI and Gemini SDKs",
                "Handle rate limits, retry mechanisms, and streaming token responses"
            ],
            'commands' => [
                "pip install openai google-generativeai python-dotenv",
                "python 01_llm_inference.py"
            ],
            'code_filename' => '01_llm_inference.py',
            'code' => "#!/usr/bin/env python3\nimport os\nfrom openai import OpenAI\nfrom dotenv import load_dotenv\n\nload_dotenv()\nclient = OpenAI(api_key=os.getenv(\"OPENAI_API_KEY\"))\n\nresponse = client.chat.completions.create(\n    model=\"gpt-4o-mini\",\n    messages=[\n        {\"role\": \"system\", \"content\": \"You are an expert AI software architect.\"},\n        {\"role\": \"user\", \"content\": \"Explain vector embeddings in 2 concise sentences.\"}\n    ],\n    temperature=0.3\n)\n\nprint(response.choices[0].message.content)\n",
            'tags' => ['LLM', 'OpenAI', 'Gemini', 'API Integration', 'Generative AI'],
            'resources' => [
                ['title' => 'OpenAI API Reference', 'url' => 'https://platform.openai.com/docs', 'icon' => 'fa-solid fa-robot', 'description' => 'Models, tokenization, streaming, and function calling documentation.'],
                ['title' => 'Google AI Studio & Gemini', 'url' => 'https://ai.google.dev/', 'icon' => 'fa-brands fa-google', 'description' => 'Guides and SDK references for Gemini 1.5 Pro and Flash models.']
            ],
            'faqs' => [
                ['q' => 'How to manage API keys securely in production?', 'a' => 'Never hardcode API keys in code or commit them to git repositories. Always store them in environment variables or cloud secret managers.']
            ]
        ],
        8 => [
            'summary' => "Master systematic prompt engineering techniques: zero-shot, few-shot with exemplars, chain-of-thought (CoT) reasoning, and output schema enforcement with Pydantic and JSON mode.",
            'objectives' => [
                "Structure prompts with role framing, task instructions, and constraints",
                "Implement few-shot examples to guide formatting and tone",
                "Use Chain-of-Thought prompting to solve multi-step mathematical and reasoning problems",
                "Enforce deterministic JSON responses using structured outputs"
            ],
            'commands' => [
                "python 02_prompt_engineering.py"
            ],
            'code_filename' => '02_prompt_engineering.py',
            'code' => "#!/usr/bin/env python3\nfrom pydantic import BaseModel, Field\nfrom openai import OpenAI\n\nclient = OpenAI()\n\nclass JobAnalysis(BaseModel):\n    title: str = Field(description=\"Identified job title\")\n    skills: list[str] = Field(description=\"Required technical skills\")\n    experience_level: str = Field(description=\"Junior, Mid, Senior, Lead\")\n\ncompletion = client.beta.chat.completions.parse(\n    model=\"gpt-4o-2024-08-06\",\n    messages=[\n        {\"role\": \"system\", \"content\": \"Extract structured hiring details from candidate requests.\"},\n        {\"role\": \"user\", \"content\": \"Looking for a Senior PHP & React engineer with 5 years experience in building microservices.\"}\n    ],\n    response_format=JobAnalysis,\n)\n\nanalysis = completion.choices[0].message.parsed\nprint(f\"Extracted Role: {analysis.title} | Level: {analysis.experience_level}\")\nprint(f\"Skills: {', '.join(analysis.skills)}\")\n",
            'tags' => ['Prompt Engineering', 'Pydantic', 'Structured Outputs', 'Chain-of-Thought'],
            'resources' => [
                ['title' => 'OpenAI Prompt Engineering Guide', 'url' => 'https://platform.openai.com/docs/guides/prompt-engineering', 'icon' => 'fa-solid fa-lightbulb', 'description' => 'Official strategies and tactics for maximizing prompt effectiveness.'],
                ['title' => 'Anthropic Prompt Engineering Tutorial', 'url' => 'https://docs.anthropic.com/en/docs/build-with-claude/prompt-engineering/overview', 'icon' => 'fa-solid fa-brain', 'description' => 'Techniques for clear prompting, formatting, and XML tag structuring.']
            ],
            'faqs' => [
                ['q' => 'What is temperature in prompt inference?', 'a' => 'Temperature controls randomness: values close to 0 produce deterministic, reproducible answers (ideal for code and extraction), while values near 0.7-1.0 generate creative prose.']
            ]
        ],
        9 => [
            'summary' => "Demystify high-dimensional vector embeddings, distance metrics (Cosine, Euclidean), and build a semantic search pipeline using ChromaDB and text-embedding-3 models.",
            'objectives' => [
                "Understand dense mathematical representations of semantic text",
                "Calculate cosine similarity between query and stored documents",
                "Store, index, and retrieve embeddings in ChromaDB local vector store",
                "Construct a foundational Retrieval-Augmented Generation (RAG) pipeline"
            ],
            'commands' => [
                "pip install chromadb openai",
                "python 03_vector_embeddings.py"
            ],
            'code_filename' => '03_vector_embeddings.py',
            'code' => "#!/usr/bin/env python3\nimport chromadb\nfrom chromadb.utils import embedding_functions\n\nchroma_client = chromadb.Client()\ncollection = chroma_client.create_collection(name=\"course_knowledge\")\n\n# Index knowledge chunks\ncollection.add(\n    documents=[\n        \"PHP 8 includes match expressions, union types, and JIT compilation.\",\n        \"React 18 introduced concurrent rendering and the useId hook.\",\n        \"MySQL 8 supports window functions and common table expressions (CTEs).\"\n    ],\n    metadatas=[{\"category\": \"backend\"}, {\"category\": \"frontend\"}, {\"category\": \"database\"}],\n    ids=[\"doc1\", \"doc2\", \"doc3\"]\n)\n\n# Query semantically\nresults = collection.query(\n    query_texts=[\"What are the latest syntax features in modern PHP?\"],\n    n_results=1\n)\n\nprint(\"Top Semantic Match:\", results['documents'][0][0])\n",
            'tags' => ['Vector DB', 'Embeddings', 'ChromaDB', 'RAG', 'Semantic Search'],
            'resources' => [
                ['title' => 'ChromaDB Documentation', 'url' => 'https://docs.trychroma.com/', 'icon' => 'fa-solid fa-database', 'description' => 'Open-source AI-native vector database guide and Python integration.'],
                ['title' => 'Pinecone Learning Center', 'url' => 'https://www.pinecone.io/learn/', 'icon' => 'fa-solid fa-layer-group', 'description' => 'Comprehensive tutorials on vector search, similarity metrics, and RAG.']
            ],
            'faqs' => [
                ['q' => 'How does vector search differ from SQL LIKE queries?', 'a' => 'SQL LIKE looks for exact substring matches. Vector search measures conceptual and semantic meaning, finding relevant information even when words are completely different.']
            ]
        ],

        // Course 3: React.js & Redux
        10 => [
            'summary' => "Comprehensive introduction to modern React 18, Vite build tooling, the Virtual DOM reconciliation engine, functional components, and modular props architecture.",
            'objectives' => [
                "Scaffold modern React projects using Vite with lightning-fast HMR",
                "Master JSX syntax rules and component decomposition",
                "Pass unidirectional data and callbacks cleanly through props",
                "Understand React 18 concurrent rendering and hydration mechanics"
            ],
            'commands' => [
                "npm create vite@latest my-react-app -- --template react",
                "npm install",
                "npm run dev"
            ],
            'code_filename' => 'App.jsx',
            'code' => "import React, { useState } from 'react';\n\nfunction LectureBadge({ count, title }) {\n  return (\n    <div className=\"flex items-center gap-2 p-3 bg-blue-50 text-blue-700 rounded-lg\">\n      <span className=\"font-bold\">{count}</span>\n      <span>{title}</span>\n    </div>\n  );\n}\n\nexport default function App() {\n  const [completed, setCompleted] = useState(0);\n\n  return (\n    <div className=\"p-8 max-w-lg mx-auto font-sans\">\n      <h1 className=\"text-2xl font-bold mb-4\">React 18 Masterclass</h1>\n      <LectureBadge count={completed} title=\"Lectures Finished\" />\n      <button \n        onClick={() => setCompleted(c => c + 1)}\n        className=\"mt-4 px-4 py-2 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition\"\n      >\n        Mark Next Lecture Complete\n      </button>\n    </div>\n  );\n}\n",
            'tags' => ['React 18', 'Vite', 'JSX', 'Components', 'Props'],
            'resources' => [
                ['title' => 'React Official Documentation', 'url' => 'https://react.dev/', 'icon' => 'fa-brands fa-react', 'description' => 'The definitive guide to modern functional React, hooks, and patterns.'],
                ['title' => 'Vite Next Generation Tooling', 'url' => 'https://vitejs.dev/', 'icon' => 'fa-solid fa-bolt', 'description' => 'Extremely fast development server and optimized build setup.']
            ],
            'faqs' => [
                ['q' => 'Why Vite instead of Create React App?', 'a' => 'Vite uses native browser ES modules during development and Rollup for production builds, making dev startup instant and HMR virtually lag-free.']
            ]
        ],
        11 => [
            'summary' => "Master React's fundamental hooks: useState for reactive local state and useEffect for lifecycle management, API synchronization, event listener subscriptions, and cleanup functions.",
            'objectives' => [
                "Handle state immutably and avoid stale closure pitfalls",
                "Synchronize components with external systems and fetch APIs via useEffect",
                "Properly specify dependency arrays to avoid infinite render loops",
                "Implement cleanup functions for timers, WebSockets, and abort controllers"
            ],
            'commands' => [
                "npm run dev",
                "npm test"
            ],
            'code_filename' => 'CourseTracker.jsx',
            'code' => "import React, { useState, useEffect } from 'react';\n\nexport default function CourseTracker({ courseId }) {\n  const [progress, setProgress] = useState(0);\n  const [isLoading, setIsLoading] = useState(true);\n\n  useEffect(() => {\n    const controller = new AbortController();\n    setIsLoading(true);\n\n    fetch(`/api/progress.php?course_id=\${courseId}`, { signal: controller.signal })\n      .then(res => res.json())\n      .then(data => {\n        setProgress(data.progress || 0);\n        setIsLoading(false);\n      })\n      .catch(err => {\n        if (err.name !== 'AbortError') console.error(err);\n      });\n\n    // Cleanup on unmount or courseId change\n    return () => controller.abort();\n  }, [courseId]);\n\n  if (isLoading) return <p className=\"text-gray-500\">Syncing progress...</p>;\n  return <div className=\"font-bold text-green-600\">Course Progress: {progress}%</div>;\n}\n",
            'tags' => ['useState', 'useEffect', 'Hooks', 'State Management', 'React 18'],
            'resources' => [
                ['title' => 'Synchronizing with Effects (React.dev)', 'url' => 'https://react.dev/learn/synchronizing-with-effects', 'icon' => 'fa-solid fa-rotate', 'description' => 'Comprehensive guide on when to use effects and how to avoid them.'],
                ['title' => 'React Hooks Reference', 'url' => 'https://react.dev/reference/react', 'icon' => 'fa-solid fa-code', 'description' => 'API specifications for useState, useEffect, useRef, and useMemo.']
            ],
            'faqs' => [
                ['q' => 'Why does my useEffect run twice in development?', 'a' => 'React 18 Strict Mode mounts, unmounts, and remounts components in development to help identify missing cleanup functions. This is disabled in production.']
            ]
        ],

        // Course 4: LangGraph
        12 => [
            'summary' => "Build stateful multi-agent architectures using LangGraph. Learn how state graphs, nodes, conditional edges, and persistence checkpoints empower agents with loops and human-in-the-loop validation.",
            'objectives' => [
                "Model multi-agent workflows as directed graphs with nodes and edges",
                "Manage state across cycles using TypedDict and state channels",
                "Implement conditional routing based on tool call outputs",
                "Integrate persistence and human-in-the-loop interruption checkpoints"
            ],
            'commands' => [
                "pip install langgraph langchain langchain-openai",
                "python 01_agent_graph.py"
            ],
            'code_filename' => '01_agent_graph.py',
            'code' => "#!/usr/bin/env python3\nfrom typing import TypedDict, Annotated, Sequence\nimport operator\nfrom langgraph.graph import StateGraph, END\nfrom langchain_core.messages import BaseMessage, HumanMessage\n\nclass AgentState(TypedDict):\n    messages: Annotated[Sequence[BaseMessage], operator.add]\n    status: str\n\ndef planner_node(state: AgentState):\n    return {\"messages\": [HumanMessage(content=\"Plan approved.\")], \"status\": \"in_progress\"}\n\ndef should_continue(state: AgentState):\n    if state.get(\"status\") == \"done\":\n        return END\n    return \"planner\"\n\nworkflow = StateGraph(AgentState)\nworkflow.add_node(\"planner\", planner_node)\nworkflow.set_entry_point(\"planner\")\nworkflow.add_edge(\"planner\", END)\n\napp = workflow.compile()\nprint(\"LangGraph stateful workflow compiled successfully!\")\n",
            'tags' => ['LangGraph', 'LangChain', 'AI Agents', 'Stateful Graphs', 'Python'],
            'resources' => [
                ['title' => 'LangGraph Documentation', 'url' => 'https://langchain-ai.github.io/langgraph/', 'icon' => 'fa-solid fa-diagram-project', 'description' => 'Official guide for stateful multi-actor agent orchestrations.'],
                ['title' => 'LangChain Python API', 'url' => 'https://python.langchain.com/', 'icon' => 'fa-solid fa-link', 'description' => 'Chains, agents, prompt templates, and integration references.']
            ],
            'faqs' => [
                ['q' => 'Why choose LangGraph over traditional linear chains?', 'a' => 'Linear chains only execute sequentially from A to B. LangGraph introduces cycles, loops, state persistence, and branching needed for true autonomous agent behavior.']
            ]
        ]
    ];

    // If predefined metadata exists for this lecture ID, use it with dynamic description fallback
    if (isset($library[$lectureId])) {
        $data = $library[$lectureId];
        if (!empty($lectureDesc)) {
            $data['summary'] = $lectureDesc;
        }
        return $data;
    }

    // Dynamic intelligent fallback for any newly added lecture
    $slugTitle = strtolower($lectureTitle);
    $cleanDesc = !empty($lectureDesc) ? $lectureDesc : "In this video lecture, Mukesh Sahu walks you through practical implementation, design patterns, and engineering principles for " . $lectureTitle . ".";

    return [
        'summary' => $cleanDesc,
        'objectives' => [
            "Master core concepts and engineering principles behind " . $lectureTitle,
            "Follow along with live hands-on coding demonstrations and architecture reviews",
            "Implement industry best practices, clean code structure, and debugging workflows",
            "Test and verify functionality in real-world platform scenarios"
        ],
        'commands' => [
            "php -v",
            "git status",
            "composer --version"
        ],
        'code_filename' => 'lecture_' . $lectureId . '_solution.php',
        'code' => "<?php\ndeclare(strict_types=1);\n\n/**\n * " . htmlspecialchars($lectureTitle) . "\n * Author: Mukesh Sahu (MukeshSahu.in)\n */\n\necho \"Executing " . addslashes(htmlspecialchars($lectureTitle)) . "...\\n\";\n",
        'tags' => [$courseCategory, 'Software Engineering', 'Best Practices', 'Tutorial'],
        'resources' => [
            ['title' => 'PHP & Web Development Manual', 'url' => 'https://www.php.net/manual/en/', 'icon' => 'fa-solid fa-book', 'description' => 'Language standards, functions, and configuration manual.'],
            ['title' => 'Platform GitHub Exercises', 'url' => $githubUrl, 'icon' => 'fa-brands fa-github', 'description' => 'Source code and sample repositories.'],
            ['title' => 'Ask Questions in Community', 'url' => $communityUrl, 'icon' => 'fa-solid fa-comments', 'description' => 'Reach out for help or architectural guidance.']
        ],
        'faqs' => [
            ['q' => 'Where can I ask questions about this lecture?', 'a' => 'You can reach out directly via the Contact page or connect with Mukesh Sahu on LinkedIn.']
        ]
    ];
}
