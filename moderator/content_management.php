<?php 

session_start();

$pageTitle = "Moderator Content Management";

$pageKey = "content_management";

require_once "moderator_guard.php";
require_once "community_guard.php";
require_once "classes/Moderator.php";

$m = new Moderator;

$posts = $m->getAllPostsInCommunity($_SESSION['current_community']);

$comments = $m->getAllCommentsInCommunity($_SESSION['current_community']);

//$comments = $m->getAllComments();



?>

<?php require_once "partials/header.php" ?>

<?php require_once "partials/sidebar.php" ?>

  <!-- Content Area -->
  <div class="content">
    <?php require_once "partials/navbar.php" ?>

    <!-- Main Dashboard Content -->
    <div class="main">
      <div class="container-fluid py-4">
        <div class="text-center mb-5">
          <h1 class="fw-bold text-light">🛠 Content Management</h1>
          <p class="text-secondary">Manage posts and comments with full control.</p>
        </div>

    <!-- Posts Management -->
    <div class="card p-4">
      <h2><i class="fa-solid fa-file-lines me-2"></i> Posts</h2>
      <input type="search" class="form-control mb-2" id="search-posts" placeholder="Search posts..." data-bs-theme="dark">
      <div class="table-responsive">
        
        <table class="table table-dark table-hover align-middle" id="posts-table-original">
          <thead>
            <tr>
              <th>#</th>
              <th>Post</th>
              <th>Author</th>
             
              <th>Status</th>
              <th>Likes</th>
              <th>Dislikes</th>
              <th>Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php $sn = 1; ?>
            <?php foreach($posts as $p) : ?>
              <tr>
              <td><?php echo $sn++; ?></td>
              <td><?php echo $p['post_content']; ?></td>
              <td><?php echo $p['member_fullname']; ?></td>
              
              <?php if($p['post_status']=='active'): ?>
                 <td><span class="badge bg-success" data-id="post_status_<?php echo $p['post_id'] ?>">Active</span></td>
                 <?php else: ?>
                  <td><span class="badge bg-danger" data-id="post_status_<?php echo $p['post_id'] ?>">Inactive</span></td>
              <?php endif; ?>
             
              <td><?php echo $p['like_count']; ?></td>
              <td><?php echo $p['dislike_count']; ?></td>
              <td><?php echo $p['post_created_at']; ?></td>
              <td>
                <button class="btn btn-action btn-edit edit-post-btn" data-id="<?php echo $p['post_id'] ?>"><i class="fa-solid fa-pen"></i> Edit</button>
                <button class="btn btn-action btn-delete delete-post-btn" data-id="<?php echo $p['post_id'] ?>"><i class="fa-solid fa-trash"></i> Delete</button>
                <button class="btn btn-action btn-status toggle-post-status-btn" data-id="<?php echo $p['post_id'] ?>" data-status="<?php echo $p['post_status'] === 'active' ? 'Deactivate' : 'Activate' ?>"><i class="fa-solid fa-toggle-on"></i> Change Status</button>
                
  

              </td>
            </tr>
            <?php endforeach ?>

            
          </tbody>
        </table>
        <table class="table table-dark table-hover align-middle d-none" id="posts-table-ajax">
          <thead>
            <tr>
              <th>#</th>
              <th>Post</th>
              <th>Author</th>
             
              <th>Status</th>
              <th>Likes</th>
              <th>Dislikes</th>
              <th>Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            
          </tbody>
          
        </table>
      </div>
    </div>

    <!-- Comments Management -->
    <div class="card p-4">
      <h2><i class="fa-solid fa-comments me-2"></i> Comments</h2>
      <input type="search" class="form-control mb-2" placeholder="Search comments..." data-bs-theme="dark" id="search-comments">
      <div class="table-responsive">
        <table class="table table-dark table-hover align-middle" id="comments-table-original">
          <thead>
            <tr>
              <th>#</th>
              <th>Comment</th>
              <th>Referenced post</th>
              <th>Author</th>
              <th>Status</th>
              <th>Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php $sn = 1; ?>
            <?php foreach($comments as $comment) :  ?>
              <tr>
                <td><?php echo $sn++; ?></td>
                <td><?php echo $comment['comment_content']; ?></td>
                <td><?php echo $comment['post_content']; ?></td>
                <td><?php echo $comment['member_fullname']; ?></td>
                <?php if($comment['comment_status']=='active'): ?>
                <td><span class="badge bg-success"  data-id="comment_status_<?php echo $comment['comment_id'] ?>">Active</span></td>
                <?php else: ?>
                <td><span class="badge bg-danger" data-id="comment_status_<?php echo $comment['comment_id'] ?>">Inactive</span></td>
                <?php endif; ?>
                <td><?php echo $comment['comment_created_at']; ?></td>
                <td>
                  <button class="btn btn-action btn-edit edit-comment-btn" data-id="<?php echo $comment['comment_id']  ?>"><i class="fa-solid fa-pen"></i> Edit</button>
                  <button class="btn btn-action btn-delete delete-comment-btn" data-id="<?php echo $comment['comment_id']  ?>"><i class="fa-solid fa-trash"></i> Delete</button>
                  <button class="btn btn-action btn-status toggle-comment-status-btn" data-id="<?php echo $comment['comment_id']  ?>" data-status="<?php echo $comment['comment_status'] === 'active' ? 'Deactivate' : 'Activate' ?>"><i class="fa-solid fa-eye-slash"></i> Change Status</button>
                </td>
              </tr>
            <?php endforeach ?>
            
          </tbody>
        </table>
        <table class="table table-dark table-hover align-middle d-none" id="comments-table-ajax">
          <thead>
            <tr>
              <th>#</th>
              <th>Comment</th>
              <th>Referenced post</th>
              <th>Author</th>
              <th>Status</th>
              <th>Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            
          </tbody>
          
        </table>
      </div>
    </div>
  </div>
    </div>

  </div>

  <script src="assets/jquery.js"></script>

   <script>
  
    $(document).ready(function(){
      
      $('#search-posts').on('keyup', function(){
        let keyword = $(this).val().trim();

        if(keyword === ''){
            $('#posts-table-ajax').addClass('d-none');
            $('#posts-table-original').removeClass('d-none');
            return;
        }

        $.ajax({
            url: 'process/process_searchposts.php',
            method: 'POST',
            data: { keyword: keyword },
            dataType: 'json',
            success: function(posts){
                let tbody = '';
                if(posts.length === 0){
                    tbody = `
                        <tr>
                          <td colspan="9" class="text-center text-light">
                            No results found
                          </td>
                        </tr>
                    `;
                }else{
                    let sn = 1;
                    posts.forEach(function(post){
                      let status_badge = post.post_status == 'active' ? 'bg-success' : 'bg-danger';
                      tbody += `
                          <tr>
                            <td>${sn++}</td>
                            <td>${post.post_content}</td>
                            <td>${post.member_fullname}</td>
                            <td><span class="badge ${status_badge}" data-id="comment_status_${post.post_id}">${post.post_status}</span> </td>
                            
                            <td>${post.like_count}</td>
                            <td>${post.dislike_count}</td>
                            <td>${post.post_created_at}</td>
                            <td>
                                <button class="btn btn-action btn-edit edit-post-btn" data-id="${post.post_id}"><i class="fa-solid fa-pen"></i> Edit</button>
                                <button class="btn btn-action btn-delete delete-post-btn" data-id="${post.post_id}"><i class="fa-solid fa-trash"></i> Delete</button>
                                <button class="btn btn-action btn-status toggle-post-status-btn" data-id="${post.post_id}" data-status="${post.post_status}"><i class="fa-solid fa-toggle-on"></i> Change Status</button>
                            </td>
                          </tr>
                      `; 
                    });
                }

              

              // Inject results
              $('#posts-table-ajax tbody').html(tbody);

              // Show AJAX table, hide original
              $('#posts-table-original').addClass('d-none');
              $('#posts-table-ajax').removeClass('d-none');
              }, 

            error: function(xhr){
              console.log(xhr.responseText); 
            }
            });
        });
    
      
        $('#search-comments').on('keyup', function(){
          let keyword = $(this).val().trim();

          if(keyword === ''){
              $('#comments-table-ajax').addClass('d-none');
              $('#comments-table-original').removeClass('d-none');
              return;
          }

          $.ajax({
              url: 'process/process_searchcomments.php',
              method: 'POST',
              data: { keyword: keyword },
              dataType: 'json',
              success: function(comments){
                  let tbody = '';
                  if(comments.length === 0){
                      tbody = `
                          <tr>
                            <td colspan="9" class="text-center text-light">
                              No results found
                            </td>
                          </tr>
                      `;
                  }else{
                      let sn = 1;
                      
                      comments.forEach(function(comment){

                        let status_badge = comment.comment_status == 'active' ? 'bg-success' : 'bg-danger';

                        tbody += `
                            <tr>
                              <td>${sn++}</td>
                              <td>${comment.comment_content}</td>
                              <td>${comment.post_content}</td>
                              <td>${comment.member_fullname}</td>
                              <td><span class="badge ${status_badge}" data-id="comment_status_${comment.comment_id}">${comment.comment_status}</span> </td>
                              
                              
                              <td>${comment.comment_created_at}</td>
                              <td>
                                  <button class="btn btn-action btn-edit edit-comment-btn" data-id="${comment.comment_id}"><i class="fa-solid fa-pen"></i> Edit</button>
                                  <button class="btn btn-action btn-delete delete-comment-btn" data-id="${comment.comment_id}"><i class="fa-solid fa-trash"></i> Delete</button>
                                  <button class="btn btn-action btn-status toggle-comment-status-btn" data-id="${comment.comment_id}" data-status="${comment.comment_status}"><i class="fa-solid fa-toggle-on"></i> Change Status</button>
                              </td>
                            </tr>
                        `; 
                      });
                  }

                  

                  // Inject results
                  $('#comments-table-ajax tbody').html(tbody);

                  // Show AJAX table, hide original

                  $('#comments-table-original').addClass('d-none');
                  $('#comments-table-ajax').removeClass('d-none');
                  }, 

                error: function(xhr){
                  console.log(xhr.responseText); 
                }
                });
        });

      
      
        // Edit post
        $(document).on('click', '.edit-post-btn', function(){
            let postId = $(this).data('id');
            let newContent = prompt("Enter new content:");
            if(newContent){
                $.post('process/process_edit_post.php', { post_id: postId, new_content: newContent }, function(res){
                    if(res.success){
                        alert("Post updated!");
                        location.reload();
                    } else {
                        alert("Failed to update post.");
                    }
                }, 'json');
            }
        });
       
        // Edit comment
        $(document).on('click', '.edit-comment-btn', function(){
            let commentId = $(this).data('id');
            let newContent = prompt("Enter new content:");
            if(newContent){
                $.post('process/process_edit_comment.php', { comment_id: commentId, new_content: newContent }, function(res){
                    if(res.success){
                        alert("Comment updated!");
                        location.reload();
                    } else {
                        alert("Failed to update comment.");
                    }
                }, 'json');
            }
        });

        // Delete post
        $(document).on('click', '.delete-post-btn', function(){
            if(confirm("Are you sure you want to delete this post?")){
                let postId = $(this).data('id');
                $.post('process/process_delete_post.php', { post_id: postId }, function(res){
                    if(res.success){
                        alert("Post deleted!");
                        location.reload();
                    } else {
                        alert("Failed to delete post.");
                    }
                }, 'json');
            }
        });
        
        // Delete comment
        $(document).on('click', '.delete-comment-btn', function(){
            if(confirm("Are you sure you want to delete this comment?")){
                let commentId = $(this).data('id');
                $.post('process/process_delete_comment.php', { comment_id: commentId }, function(res){
                    if(res.success){
                        alert("Comment deleted!");
                        location.reload();
                    } else {
                        alert("Failed to delete comment.");
                    }
                }, 'json');
            }
        });

        // toggle post status
        $(document).on('click', '.toggle-post-status-btn', function(){
          let postId = $(this).data('id');
          let button = $(this);

          $.post('process/process_toggle_status.php', { post_id: postId }, function(res){
              if(res.success){
                  
                  button.text(res.new_status === 'Active' ? 'Deactivate' : 'Activate');
                  button.removeClass('btn-danger btn-success')
                        .addClass(res.new_status === 'Active' ? 'btn-danger' : 'btn-success');
                  
                 
                  button.closest('tr').find('td:nth-child(5)').text(res.new_status);
                  location.reload();
              } else {
                  alert("Failed to toggle status.");
              }
          }, 'json');
        });
        
        // toggle comment status
        $(document).on('click', '.toggle-comment-status-btn', function(){
          let commentId = $(this).data('id');
          let button = $(this);

          $.post('process/process_toggle_comment_status.php', { comment_id: commentId }, function(res){
              if(res.success){
                  
                  button.text(res.new_status === 'Active' ? 'Deactivate' : 'Activate');
                  button.removeClass('btn-danger btn-success')
                        .addClass(res.new_status === 'Active' ? 'btn-danger' : 'btn-success');
                  
                 
                  button.closest('tr').find('td:nth-child(5)').text(res.new_status);
                  location.reload();
              } else {
                  alert("Failed to toggle status.");
              }
          }, 'json');
        });




      });

  </script>

  <?php require_once "partials/footer.php" ?>
  




  

