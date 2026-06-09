<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Category;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $php = Category::where('slug', 'php')->first();
        $laravel = Category::where('slug', 'laravel')->first();
        $vue = Category::where('slug', 'vuejs')->first();
        $js = Category::where('slug', 'javascript')->first();

        // ===== PHP BASIC =====
        $phpQuestions = [
            [
                'question' => 'What is the difference between == and === in PHP?',
                'answer' => '== compares values with type coercion.\n=== compares both value AND type.\n\n```php\n0 == "0"   // true\n0 === "0"  // false\n1 == true  // true\n1 === true // false\n```\n\nAlways use === in production to avoid bugs.',
                'difficulty' => 'easy',
            ],
            [
                'question' => 'What is the difference between include and require?',
                'answer' => 'include: file not found → WARNING, script continues\nrequire: file not found → FATAL ERROR, script stops\n\nUse require for critical files (config, database).\nUse include for optional files (sidebar).',
                'difficulty' => 'easy',
            ],
            [
                'question' => 'What are the differences between echo and print in PHP?',
                'answer' => 'echo:\n- No return value\n- Can output multiple strings: echo "a", "b"\n- Slightly faster\n\nprint:\n- Returns 1 (can be used in expressions)\n- Only one argument\n\n```php\necho "Hello", " World";\nprint "Hello";\n$result = print "Hello"; // $result = 1\n```',
                'difficulty' => 'easy',
            ],
            [
                'question' => 'What is the difference between GET and POST in PHP?',
                'answer' => 'GET:\n- Data visible in URL\n- Can be bookmarked\n- Limited data size (~2KB)\n- Used for reading data\n\nPOST:\n- Data in request body\n- Not visible in URL\n- No size limit\n- Used for creating/updating data\n\n```php\n$name = $_GET["name"];   // from URL\n$name = $_POST["name"];  // from form body\n```',
                'difficulty' => 'easy',
            ],
            [
                'question' => 'What is a PHP Session and how does it work?',
                'answer' => 'Session stores data on the SERVER. User gets a session ID cookie.\n\n```php\nsession_start(); // must be first!\n\n$_SESSION["user_id"] = 1;\n$_SESSION["name"] = "Khaled";\n\necho $_SESSION["name"]; // Khaled\n\nsession_destroy(); // logout\n```\n\nSessions are safer than cookies because data is on server.',
                'difficulty' => 'easy',
            ],
            [
                'question' => 'What is a PHP Cookie?',
                'answer' => 'Cookie stores data on the CLIENT (browser).\n\n```php\n// Set cookie\nsetcookie("username", "Khaled", time() + 3600);\n\n// Read cookie\necho $_COOKIE["username"];\n\n// Delete cookie\nsetcookie("username", "", time() - 1);\n```\n\nCookies can be modified by user - never store sensitive data!',
                'difficulty' => 'easy',
            ],
            [
                'question' => 'What are PHP data types?',
                'answer' => 'PHP has 8 data types:\n\nScalar:\n- string: "Hello"\n- integer: 42\n- float: 3.14\n- boolean: true/false\n\nCompound:\n- array: [1, 2, 3]\n- object: new MyClass()\n\nSpecial:\n- null: NULL\n- resource: database connection\n\n```php\n$str = "Hello";\n$int = 42;\n$float = 3.14;\n$bool = true;\n$arr = [1, 2, 3];\n$null = null;\n```',
                'difficulty' => 'easy',
            ],
            [
                'question' => 'What is the difference between array_map, array_filter and array_reduce?',
                'answer' => '```php\n$numbers = [1, 2, 3, 4, 5];\n\n// array_map - transforms each element\n$doubled = array_map(fn($n) => $n * 2, $numbers);\n// [2, 4, 6, 8, 10]\n\n// array_filter - keeps elements matching condition\n$even = array_filter($numbers, fn($n) => $n % 2 === 0);\n// [2, 4]\n\n// array_reduce - reduces to single value\n$sum = array_reduce($numbers, fn($carry, $n) => $carry + $n, 0);\n// 15\n```',
                'difficulty' => 'medium',
            ],
            [
                'question' => 'What is a Trait in PHP?',
                'answer' => 'A Trait allows code reuse in multiple classes without inheritance.\n\n```php\ntrait Loggable {\n    public function log($message) {\n        echo "Log: " . $message;\n    }\n}\n\ntrait Timestamps {\n    public function getCreatedAt() {\n        return $this->created_at;\n    }\n}\n\nclass User {\n    use Loggable, Timestamps;\n}\n\nclass Product {\n    use Loggable;\n}\n```\n\nTraits solve the multiple inheritance problem in PHP.',
                'difficulty' => 'medium',
            ],
            [
                'question' => 'What is Dependency Injection in PHP?',
                'answer' => 'DI means a class receives dependencies from outside instead of creating them.\n\n```php\n// BAD - tight coupling\nclass OrderService {\n    public function __construct() {\n        $this->repo = new OrderRepository();\n    }\n}\n\n// GOOD - dependency injection\nclass OrderService {\n    public function __construct(\n        private OrderRepository $repo\n    ) {}\n}\n\n// Inject when creating\n$service = new OrderService(new OrderRepository());\n```\n\nBenefits: testable, flexible, follows SOLID.',
                'difficulty' => 'medium',
            ],
            [
                'question' => 'What is the difference between abstract class and interface in PHP?',
                'answer' => 'Abstract Class:\n- Can have implemented methods\n- Can have properties\n- Single inheritance only\n- Use when classes share code\n\nInterface:\n- Only method signatures (no implementation)\n- No properties (only constants)\n- Multiple interfaces allowed\n- Use to define contracts\n\n```php\nabstract class Animal {\n    abstract public function speak();\n    public function breathe() { echo "breathing"; }\n}\n\ninterface Flyable {\n    public function fly();\n}\n\nclass Bird extends Animal implements Flyable {\n    public function speak() { echo "tweet"; }\n    public function fly() { echo "flying"; }\n}\n```',
                'difficulty' => 'medium',
            ],
            [
                'question' => 'What are PHP magic methods?',
                'answer' => 'Magic methods are special methods starting with __ that PHP calls automatically.\n\n```php\nclass User {\n    private $data = [];\n\n    // Called when object created\n    public function __construct($name) {\n        $this->data["name"] = $name;\n    }\n\n    // Called when accessing undefined property\n    public function __get($key) {\n        return $this->data[$key] ?? null;\n    }\n\n    // Called when setting undefined property\n    public function __set($key, $value) {\n        $this->data[$key] = $value;\n    }\n\n    // Called when converting to string\n    public function __toString() {\n        return $this->data["name"];\n    }\n}\n\n$user = new User("Khaled");\necho $user->name; // calls __get\necho $user; // calls __toString\n```',
                'difficulty' => 'hard',
            ],
            [
                'question' => 'What is SQL Injection and how to prevent it in PHP?',
                'answer' => 'SQL Injection: attacker injects SQL code through user input.\n\n```php\n// VULNERABLE\n$email = $_GET["email"]; // "admin" OR "1"="1"\n$query = "SELECT * FROM users WHERE email = "$email"";\n// Returns ALL users!\n\n// SAFE - Prepared Statements\n$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");\n$stmt->execute([$email]);\n\n// SAFE - Named parameters\n$stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");\n$stmt->execute(["email" => $email]);\n```\n\nAlways use prepared statements. Never concatenate user input in SQL!',
                'difficulty' => 'medium',
            ],
            [
                'question' => 'What is the difference between PDO and MySQLi?',
                'answer' => 'PDO (PHP Data Objects):\n- Supports 12+ databases\n- Object-oriented only\n- Named parameters (:name)\n- More flexible\n\nMySQLi:\n- MySQL only\n- Object-oriented AND procedural\n- Positional parameters (?)\n\n```php\n// PDO\n$pdo = new PDO("mysql:host=localhost;dbname=test", $user, $pass);\n$stmt = $pdo->prepare("SELECT * FROM users WHERE id = :id");\n$stmt->execute(["id" => 1]);\n\n// MySQLi\n$mysqli = new mysqli("localhost", $user, $pass, "test");\n$stmt = $mysqli->prepare("SELECT * FROM users WHERE id = ?");\n$stmt->bind_param("i", $id);\n```\n\nPDO is recommended for new projects - more portable.',
                'difficulty' => 'medium',
            ],
            [
                'question' => 'What is OOP in PHP? Explain the 4 main principles.',
                'answer' => '1. Encapsulation: Hide internal data, expose only what needed\n```php\nclass User {\n    private $password; // hidden\n    public function setPassword($p) {\n        $this->password = password_hash($p, PASSWORD_BCRYPT);\n    }\n}\n```\n\n2. Inheritance: Child class extends parent\n```php\nclass Admin extends User {\n    public function deleteUser() {}\n}\n```\n\n3. Polymorphism: Same method, different behavior\n```php\nclass Cat extends Animal {\n    public function speak() { return "Meow"; }\n}\nclass Dog extends Animal {\n    public function speak() { return "Woof"; }\n}\n```\n\n4. Abstraction: Hide complexity, show only interface\n```php\nabstract class Payment {\n    abstract public function process($amount);\n}\n```',
                'difficulty' => 'medium',
            ],
        ];

        foreach ($phpQuestions as $q) {
            Question::create([
                'category_id' => $php->id,
                'question' => $q['question'],
                'answer' => $q['answer'],
                'difficulty' => $q['difficulty'],
                'type' => 'technical',
                'is_active' => true,
            ]);
        }

        // ===== JAVASCRIPT =====
        $jsQuestions = [
            [
                'question' => 'What is the difference between var, let and const?',
                'answer' => 'var:\n- Function scoped\n- Hoisted\n- Can be re-declared\n\nlet:\n- Block scoped\n- Not hoisted\n- Cannot be re-declared\n\nconst:\n- Block scoped\n- Cannot be reassigned\n- Must be initialized\n\n```javascript\nvar x = 1;   // function scope\nlet y = 2;   // block scope\nconst z = 3; // block scope, immutable\n\nif (true) {\n    var a = 1;   // accessible outside\n    let b = 2;   // NOT accessible outside\n}\nconsole.log(a); // 1\nconsole.log(b); // ReferenceError!\n```',
                'difficulty' => 'easy',
            ],
            [
                'question' => 'What is the Event Loop in JavaScript?',
                'answer' => 'Event Loop allows JavaScript to be non-blocking despite being single-threaded.\n\nExecution order:\n1. Call Stack - synchronous code\n2. Microtask Queue - Promises\n3. Macrotask Queue - setTimeout\n\n```javascript\nconsole.log("A");\nsetTimeout(() => console.log("B"), 0);\nPromise.resolve().then(() => console.log("C"));\nconsole.log("D");\n\n// Output: A, D, C, B\n```',
                'difficulty' => 'medium',
            ],
            [
                'question' => 'What is a closure in JavaScript?',
                'answer' => 'A closure is a function that remembers variables from its outer scope.\n\n```javascript\nfunction makeCounter() {\n    let count = 0;\n    return {\n        increment: () => count++,\n        getCount: () => count\n    };\n}\n\nconst c1 = makeCounter();\nconst c2 = makeCounter();\n\nc1.increment();\nc1.increment();\n\nconsole.log(c1.getCount()); // 2\nconsole.log(c2.getCount()); // 0 - separate closure!\n```\n\nClosures enable data privacy and the module pattern.',
                'difficulty' => 'medium',
            ],
            [
                'question' => 'What is the difference between null and undefined?',
                'answer' => 'undefined: variable declared but not assigned\nnull: intentional absence of value\n\n```javascript\nlet x;                    // undefined\nlet y = null;             // null\n\nconsole.log(typeof undefined); // "undefined"\nconsole.log(typeof null);      // "object" (JS bug!)\n\nconsole.log(null == undefined);  // true\nconsole.log(null === undefined); // false\n```',
                'difficulty' => 'easy',
            ],
            [
                'question' => 'What is Promise in JavaScript?',
                'answer' => 'Promise represents a value that will be available in the future.\n\nStates: pending → fulfilled / rejected\n\n```javascript\nconst promise = new Promise((resolve, reject) => {\n    setTimeout(() => resolve("data"), 1000);\n});\n\n// .then/.catch\npromise\n    .then(data => console.log(data))\n    .catch(err => console.error(err));\n\n// async/await\nasync function fetchData() {\n    try {\n        const data = await promise;\n        console.log(data);\n    } catch (err) {\n        console.error(err);\n    }\n}\n```',
                'difficulty' => 'medium',
            ],
            [
                'question' => 'What is the difference between == and === in JavaScript?',
                'answer' => '== loose equality - does type coercion\n=== strict equality - checks value AND type\n\n```javascript\n0 == "0"    // true (type coercion)\n0 === "0"   // false\nnull == undefined  // true\nnull === undefined // false\n[] == false  // true\n[] === false // false\n```\n\nAlways use === to avoid unexpected behavior!',
                'difficulty' => 'easy',
            ],
            [
                'question' => 'What is async/await in JavaScript?',
                'answer' => 'async/await is syntactic sugar for Promises - makes async code look synchronous.\n\n```javascript\n// With Promises\nfetch("/api/user")\n    .then(res => res.json())\n    .then(data => console.log(data))\n    .catch(err => console.error(err));\n\n// With async/await - cleaner!\nasync function getUser() {\n    try {\n        const res = await fetch("/api/user");\n        const data = await res.json();\n        console.log(data);\n    } catch (err) {\n        console.error(err);\n    }\n}\n```\n\nawait pauses execution until Promise resolves.',
                'difficulty' => 'medium',
            ],
            [
                'question' => 'What is the difference between arrow functions and regular functions?',
                'answer' => '1. this binding:\n```javascript\nconst obj = {\n    name: "Khaled",\n    // Regular - this = obj\n    greet: function() { console.log(this.name); },\n    // Arrow - this = outer scope (window)\n    greetArrow: () => { console.log(this.name); }\n};\n\nobj.greet();      // "Khaled"\nobj.greetArrow(); // undefined\n```\n\n2. Arrow functions cannot be used as constructors\n3. Arrow functions have no arguments object\n4. Arrow functions are more concise',
                'difficulty' => 'medium',
            ],
            [
                'question' => 'What is hoisting in JavaScript?',
                'answer' => 'Hoisting moves declarations to the top of scope before execution.\n\n```javascript\n// var is hoisted\nconsole.log(x); // undefined (not error!)\nvar x = 5;\n\n// let/const are NOT hoisted\nconsole.log(y); // ReferenceError!\nlet y = 5;\n\n// Functions are fully hoisted\ngreet(); // works!\nfunction greet() {\n    console.log("Hello");\n}\n\n// Function expressions are NOT hoisted\nsayHi(); // TypeError!\nconst sayHi = () => console.log("Hi");\n```',
                'difficulty' => 'medium',
            ],
            [
                'question' => 'What are array methods map, filter and reduce?',
                'answer' => '```javascript\nconst numbers = [1, 2, 3, 4, 5];\n\n// map - transforms each element\nconst doubled = numbers.map(n => n * 2);\n// [2, 4, 6, 8, 10]\n\n// filter - keeps matching elements\nconst even = numbers.filter(n => n % 2 === 0);\n// [2, 4]\n\n// reduce - reduces to single value\nconst sum = numbers.reduce((acc, n) => acc + n, 0);\n// 15\n\n// Chain them!\nconst result = numbers\n    .filter(n => n % 2 === 0)\n    .map(n => n * 3)\n    .reduce((acc, n) => acc + n, 0);\n// 18\n```',
                'difficulty' => 'medium',
            ],
        ];

        foreach ($jsQuestions as $q) {
            Question::create([
                'category_id' => $js->id,
                'question' => $q['question'],
                'answer' => $q['answer'],
                'difficulty' => $q['difficulty'],
                'type' => 'technical',
                'is_active' => true,
            ]);
        }

        // ===== LARAVEL =====
        $laravelQuestions = [
            [
                'question' => 'What is the N+1 problem and how to fix it in Laravel?',
                'answer' => 'N+1: 1 query for collection + N queries for each relation.\n\n```php\n// BAD - N+1\n$users = User::all(); // 1 query\nforeach ($users as $user) {\n    echo $user->orders; // 1 query per user!\n}\n// 100 users = 101 queries!\n\n// GOOD - Eager Loading\n$users = User::with("orders")->get();\n// Always 2 queries total!\n\n// Multiple relations\n$users = User::with(["orders", "profile"])->get();\n```',
                'difficulty' => 'medium',
            ],
            [
                'question' => 'What is Laravel Middleware?',
                'answer' => 'Middleware filters HTTP requests before reaching the controller.\n\n```php\n// Apply to routes\nRoute::middleware("auth:sanctum")->group(function () {\n    Route::get("/profile", [ProfileController::class, "show"]);\n});\n\n// Custom middleware\nclass IsAdmin {\n    public function handle(Request $request, Closure $next) {\n        if (!$request->user()->is_admin) {\n            return response()->json(["error" => "Forbidden"], 403);\n        }\n        return $next($request);\n    }\n}\n```\n\nUses: authentication, authorization, logging, rate limiting.',
                'difficulty' => 'medium',
            ],
            [
                'question' => 'What is Eloquent ORM?',
                'answer' => 'Eloquent maps database tables to PHP classes.\n\n```php\n// Model = Table\nclass User extends Model {}\n\n// CRUD\n$users = User::all();\n$user = User::find(1);\n$user = User::where("email", "test@test.com")->first();\n\nUser::create(["name" => "Khaled", "email" => "k@k.com"]);\n$user->update(["name" => "New Name"]);\n$user->delete();\n\n// Relations\n$user->orders;    // hasMany\n$order->user;     // belongsTo\n$user->roles;     // belongsToMany\n```',
                'difficulty' => 'easy',
            ],
            [
                'question' => 'What is Laravel Sanctum?',
                'answer' => 'Sanctum provides API token authentication for SPAs and mobile apps.\n\n```php\n// Login - create token\n$token = $user->createToken("auth")->plainTextToken;\n\n// Protect routes\nRoute::middleware("auth:sanctum")->group(function () {\n    Route::get("/me", fn(Request $r) => $r->user());\n});\n\n// Logout - delete token\n$request->user()->currentAccessToken()->delete();\n```\n\nFrontend sends token in Authorization header:\nAuthorization: Bearer {token}',
                'difficulty' => 'medium',
            ],
            [
                'question' => 'What is the Service Layer pattern in Laravel?',
                'answer' => 'Service Layer separates business logic from controllers.\n\n```php\n// Without Service Layer - fat controller\nclass OrderController {\n    public function store(Request $request) {\n        // validation, business logic, DB, email... all here!\n    }\n}\n\n// With Service Layer\nclass OrderController {\n    public function store(Request $request, OrderService $service) {\n        $order = $service->createOrder($request->validated());\n        return response()->json($order);\n    }\n}\n\nclass OrderService {\n    public function createOrder(array $data): Order {\n        // business logic here\n        $order = Order::create($data);\n        $this->sendConfirmation($order);\n        return $order;\n    }\n}\n```',
                'difficulty' => 'hard',
            ],
        ];

        foreach ($laravelQuestions as $q) {
            Question::create([
                'category_id' => $laravel->id,
                'question' => $q['question'],
                'answer' => $q['answer'],
                'difficulty' => $q['difficulty'],
                'type' => 'technical',
                'is_active' => true,
            ]);
        }

        // ===== VUE.JS =====
        $vueQuestions = [
            [
                'question' => 'What is the difference between ref and reactive in Vue 3?',
                'answer' => 'ref: for primitives (string, number, boolean)\nreactive: for objects and arrays\n\n```javascript\n// ref - needs .value\nconst count = ref(0);\ncount.value++;\n\n// reactive - direct access\nconst user = reactive({ name: "Khaled", age: 40 });\nuser.name = "New Name";\n\n// In template - both work the same\n// Vue auto-unwraps ref in template\n```',
                'difficulty' => 'easy',
            ],
            [
                'question' => 'What is the difference between computed and watch?',
                'answer' => 'computed: returns cached value, recalculates only when dependencies change\nwatch: runs side effects when value changes\n\n```javascript\n// computed - for derived values\nconst fullName = computed(() =>\n    firstName.value + " " + lastName.value\n);\n\n// watch - for side effects\nwatch(userId, async (newId) => {\n    userData.value = await fetchUser(newId);\n});\n\n// watchEffect - runs immediately\nwatchEffect(() => {\n    console.log("count is:", count.value);\n});\n```',
                'difficulty' => 'medium',
            ],
            [
                'question' => 'What is the Composition API vs Options API?',
                'answer' => 'Options API (Vue 2 style):\n```javascript\nexport default {\n    data() { return { count: 0 } },\n    methods: { increment() { this.count++ } },\n    computed: { double() { return this.count * 2 } }\n}\n```\n\nComposition API (Vue 3 recommended):\n```javascript\n<script setup>\nconst count = ref(0);\nfunction increment() { count.value++ }\nconst double = computed(() => count.value * 2);\n</script>\n```\n\nComposition API: better code organization, better TypeScript support, easier to extract reusable logic (composables).',
                'difficulty' => 'medium',
            ],
            [
                'question' => 'What is v-model and how does it work?',
                'answer' => 'v-model creates two-way data binding.\n\n```html\n<input v-model="name" />\n\n<!-- Is equivalent to: -->\n<input :value="name" @input="name = $event.target.value" />\n```\n\nOn custom components:\n```javascript\n// Parent\n<MyInput v-model="email" />\n\n// Child - MyInput.vue\nconst props = defineProps(["modelValue"]);\nconst emit = defineEmits(["update:modelValue"]);\n```',
                'difficulty' => 'medium',
            ],
            [
                'question' => 'What is Pinia and why use it instead of Vuex?',
                'answer' => 'Pinia is the official Vue state management library (replaced Vuex).\n\n```javascript\n// Define store\nexport const useUserStore = defineStore("user", () => {\n    const user = ref(null);\n    const isLoggedIn = computed(() => !!user.value);\n\n    async function login(credentials) {\n        user.value = await api.login(credentials);\n    }\n\n    return { user, isLoggedIn, login };\n});\n\n// Use in component\nconst store = useUserStore();\nstore.login({ email, password });\nconsole.log(store.isLoggedIn);\n```\n\nPinia advantages over Vuex: simpler, TypeScript support, no mutations, devtools support.',
                'difficulty' => 'medium',
            ],
        ];

        foreach ($vueQuestions as $q) {
            Question::create([
                'category_id' => $vue->id,
                'question' => $q['question'],
                'answer' => $q['answer'],
                'difficulty' => $q['difficulty'],
                'type' => 'technical',
                'is_active' => true,
            ]);
        }

        // ===== DEVOPS =====
$devops = Category::where('slug', 'devops')->first();

$devopsQuestions = [
    [
        'question' => 'What is Docker and why use it?',
        'answer' => 'Docker is a containerization platform that packages applications with all dependencies.\n\n```dockerfile\n# Dockerfile\nFROM php:8.2-cli\nWORKDIR /app\nCOPY . .\nRUN composer install\nCMD ["php", "artisan", "serve", "--host=0.0.0.0"]\n```\n\n```bash\n# Build and run\ndocker build -t myapp .\ndocker run -p 8000:8000 myapp\n```\n\nBenefits:\n- Same environment everywhere\n- No "works on my machine" problem\n- Easy deployment\n- Isolated dependencies',
        'difficulty' => 'medium',
    ],
    [
        'question' => 'What is CI/CD?',
        'answer' => 'CI/CD = Continuous Integration / Continuous Deployment\n\nCI: Automatically test code on every push\nCD: Automatically deploy when tests pass\n\n```yaml\n# GitHub Actions example\nname: Deploy\non: [push]\njobs:\n  deploy:\n    runs-on: ubuntu-latest\n    steps:\n      - uses: actions/checkout@v2\n      - name: Run tests\n        run: php artisan test\n      - name: Deploy\n        run: ./deploy.sh\n```\n\nBenefits:\n- Catch bugs early\n- Faster releases\n- Less manual work',
        'difficulty' => 'medium',
    ],
    [
        'question' => 'What is the difference between Git merge and Git rebase?',
        'answer' => 'merge: combines branches, keeps history\nrebase: moves commits to new base, linear history\n\n```bash\n# Merge - creates merge commit\ngit checkout main\ngit merge feature-branch\n\n# Rebase - replays commits\ngit checkout feature-branch\ngit rebase main\n```\n\nUse merge for: public branches, preserving history\nUse rebase for: local cleanup, linear history\n\nNever rebase public/shared branches!',
        'difficulty' => 'medium',
    ],
    [
        'question' => 'What is a load balancer?',
        'answer' => 'Load balancer distributes traffic across multiple servers.\n\n```\nUsers → Load Balancer → Server 1\n                     → Server 2\n                     → Server 3\n```\n\nBenefits:\n- No single point of failure\n- Handle more traffic\n- Zero downtime deployments\n\nAlgorithms:\n- Round Robin: server 1, 2, 3, 1, 2, 3...\n- Least Connections: server with fewest connections\n- IP Hash: same user → same server',
        'difficulty' => 'medium',
    ],
    [
        'question' => 'What is Redis and when to use it?',
        'answer' => 'Redis is an in-memory key-value store. Very fast!\n\n```php\n// Cache expensive query\n$users = Cache::remember("all_users", 3600, function() {\n    return User::all();\n});\n\n// Session storage\nSession::put("user_id", 1);\n\n// Queue jobs\ndispatch(new SendEmailJob($user));\n```\n\nUse Redis for:\n- Caching (database query results)\n- Sessions\n- Queues\n- Rate limiting\n- Real-time features',
        'difficulty' => 'medium',
    ],
];

foreach ($devopsQuestions as $q) {
    Question::create([
        'category_id' => $devops->id,
        'question' => $q['question'],
        'answer' => $q['answer'],
        'difficulty' => $q['difficulty'],
        'type' => 'technical',
        'is_active' => true,
    ]);
}

// ===== NODE.JS =====
$nodejs = Category::where('slug', 'nodejs')->first();

$nodejsQuestions = [
    [
        'question' => 'What is Node.js and how does it work?',
        'answer' => 'Node.js is a JavaScript runtime built on Chrome\'s V8 engine.\n\nKey features:\n- Non-blocking I/O\n- Event-driven\n- Single-threaded but async\n- NPM ecosystem\n\n```javascript\nconst http = require("http");\n\nconst server = http.createServer((req, res) => {\n    res.writeHead(200);\n    res.end("Hello World!");\n});\n\nserver.listen(3000);\nconsole.log("Server running on port 3000");\n```',
        'difficulty' => 'easy',
    ],
    [
        'question' => 'What is Express.js?',
        'answer' => 'Express is a minimal Node.js web framework.\n\n```javascript\nconst express = require("express");\nconst app = express();\n\napp.use(express.json());\n\n// Routes\napp.get("/users", async (req, res) => {\n    const users = await User.findAll();\n    res.json(users);\n});\n\napp.post("/users", async (req, res) => {\n    const user = await User.create(req.body);\n    res.status(201).json(user);\n});\n\napp.listen(3000);\n```',
        'difficulty' => 'easy',
    ],
    [
        'question' => 'What is the difference between require and import in Node.js?',
        'answer' => 'require: CommonJS (older)\nimport: ES Modules (newer)\n\n```javascript\n// CommonJS - require\nconst express = require("express");\nconst { Router } = require("express");\n\nmodule.exports = { myFunction };\n\n// ES Modules - import\nimport express from "express";\nimport { Router } from "express";\n\nexport const myFunction = () => {};\nexport default myFunction;\n```\n\nES Modules is the modern standard. Use import when possible.',
        'difficulty' => 'easy',
    ],
    [
        'question' => 'What is middleware in Express.js?',
        'answer' => 'Middleware functions execute during the request-response cycle.\n\n```javascript\n// Logger middleware\napp.use((req, res, next) => {\n    console.log(`${req.method} ${req.url}`);\n    next(); // pass to next middleware\n});\n\n// Auth middleware\nconst authenticate = (req, res, next) => {\n    const token = req.headers.authorization;\n    if (!token) {\n        return res.status(401).json({ error: "Unauthorized" });\n    }\n    next();\n};\n\n// Apply to specific routes\napp.get("/protected", authenticate, (req, res) => {\n    res.json({ data: "secret" });\n});\n```',
        'difficulty' => 'medium',
    ],
];

foreach ($nodejsQuestions as $q) {
    Question::create([
        'category_id' => $nodejs->id,
        'question' => $q['question'],
        'answer' => $q['answer'],
        'difficulty' => $q['difficulty'],
        'type' => 'technical',
        'is_active' => true,
    ]);
}

// ===== MOBILE =====
$mobile = Category::where('slug', 'mobile')->first();

$mobileQuestions = [
    [
        'question' => 'What is React Native?',
        'answer' => 'React Native lets you build mobile apps using JavaScript and React.\n\n```javascript\nimport { View, Text, StyleSheet } from "react-native";\n\nexport default function App() {\n    return (\n        <View style={styles.container}>\n            <Text>Hello from React Native!</Text>\n        </View>\n    );\n}\n\nconst styles = StyleSheet.create({\n    container: {\n        flex: 1,\n        justifyContent: "center",\n        alignItems: "center",\n    },\n});\n```\n\nOne codebase → iOS + Android apps!\nPerformance close to native.',
        'difficulty' => 'easy',
    ],
    [
        'question' => 'What is the difference between React Native and Flutter?',
        'answer' => 'React Native:\n- JavaScript/TypeScript\n- Uses native components\n- Large ecosystem (npm)\n- Meta backed\n- Good if you know React\n\nFlutter:\n- Dart language\n- Own rendering engine\n- Better performance\n- Google backed\n- More consistent UI\n\nChoose React Native if: JavaScript team\nChoose Flutter if: best performance needed',
        'difficulty' => 'medium',
    ],
    [
        'question' => 'What is Swift and when to use it?',
        'answer' => 'Swift is Apple\'s programming language for iOS and macOS.\n\n```swift\n// Simple Swift example\nstruct User {\n    let name: String\n    let age: Int\n\n    func greet() -> String {\n        return "Hello, \\(name)!"\n    }\n}\n\nlet user = User(name: "Khaled", age: 40)\nprint(user.greet()) // Hello, Khaled!\n```\n\nUse Swift for:\n- Native iOS apps\n- Best performance on Apple devices\n- Access to all Apple APIs\n- App Store deployment',
        'difficulty' => 'easy',
    ],
];

foreach ($mobileQuestions as $q) {
    Question::create([
        'category_id' => $mobile->id,
        'question' => $q['question'],
        'answer' => $q['answer'],
        'difficulty' => $q['difficulty'],
        'type' => 'technical',
        'is_active' => true,
    ]);
}

        $this->command->info('✅ Questions seeded successfully!');
    }
}