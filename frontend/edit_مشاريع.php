**edit_مشاريع.php**

<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['logged_in'])) {
    header('Location: login.php');
    exit;
}

// Get project ID from URL
$id = $_GET['id'];

// Fetch project details via AJAX
$project = json_decode(file_get_contents('../backend/مشاريع.php?id=' . $id), true);

// Check if project exists
if (empty($project)) {
    echo 'Project not found!';
    exit;
}

// Set page title and mod slug
$page_title = 'Edit Project';
$mod_slug = 'projects';

// Include header
include 'header.php';
?>

<!-- Page content -->
<div class="container mx-auto p-4 pt-6 md:p-6 lg:px-12">
    <h1 class="text-3xl font-bold mb-4"><?= $page_title ?></h1>

    <!-- Form -->
    <form id="edit-project-form" class="bg-white rounded shadow-md p-4">
        <div class="mb-4">
            <label for="title" class="block text-sm font-bold mb-2">Title:</label>
            <input type="text" id="title" name="title" class="block w-full p-2 border border-gray-300 rounded" value="<?= $project['title'] ?>">
        </div>

        <div class="mb-4">
            <label for="description" class="block text-sm font-bold mb-2">Description:</label>
            <textarea id="description" name="description" class="block w-full p-2 border border-gray-300 rounded"><?= $project['description'] ?></textarea>
        </div>

        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-2 px-4 rounded">Save Changes</button>
    </form>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        // Populate form fields
        $('#title').val('<?= $project['title'] ?>');
        $('#description').val('<?= $project['description'] ?>');

        // Submit form via AJAX
        $('#edit-project-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                type: 'PUT',
                url: '../backend/مشاريع.php',
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        window.location.href = 'list_<?= $mod_slug ?>.php';
                    } else {
                        alert('Error updating project!');
                    }
                }
            });
        });
    });
</script>

<!-- Footer -->
<?php include 'footer.php'; ?>


**backend/مشاريع.php**

<?php
// Check if project ID is set
if (!isset($_GET['id'])) {
    echo json_encode(array('error' => 'Project ID not set!'));
    exit;
}

// Get project details from database
$project = get_project($_GET['id']);

// Check if project exists
if (empty($project)) {
    echo json_encode(array('error' => 'Project not found!'));
    exit;
}

// Return project details as JSON
echo json_encode($project);
exit;

// Function to get project details from database
function get_project($id) {
    // Connect to database
    $db = new PDO('mysql:host=localhost;dbname=database', 'username', 'password');

    // Prepare query
    $stmt = $db->prepare('SELECT * FROM projects WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Fetch project details
    $project = $stmt->fetch(PDO::FETCH_ASSOC);

    // Close database connection
    $db = null;

    return $project;
}