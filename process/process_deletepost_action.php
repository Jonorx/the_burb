<?php
session_start();

require_once "../classes/Member.php";
require_once "../classes/Post.php";

$m = new Member;
$p = new Post;

if (isset($_POST['action'])) {
    if ($_POST['action'] == 'delete') {
        $postId = $_POST['post_id'];

        $deleted = $p->delete_post($postId);

        $data = [
            'success' => $deleted ? true : false,
            'post_id' => $postId
        ];

        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }
}



// Delegate click event (important if posts are dynamically added)
// $(document).on('click', '.deletebtn', function(){
//     var postId = $(this).data('post'); // get post_id from data attribute

//     if(confirm("Are you sure you want to delete this post?")) {
//         $.ajax({
//             url: "process/process_post_action.php",
//             method: "POST",
//             data: { post_id: postId, action: 'delete' },
//             dataType: "json",
//             success: function(response){
//                 if(response.success){
//                     // Remove post from DOM
//                     $("#" + response.post_id).closest('.row').remove();
//                 } else {
//                     alert("Failed to delete post.");
//                 }
//             },
//             error: function(xhr, status, error){
//                 console.error("Delete AJAX Error:", status, error);
//                 console.error("Response:", xhr.responseText);
//                 alert("An error occurred while deleting.");
//             }
//         });
//     }
// });
