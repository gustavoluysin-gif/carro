const postContainer = document.getElementById('post-container');
const postId = new URLSearchParams(window.location.search).get('id');
document.getElementById('post_id').value = postId;

// Carregar post individual
fetch(`api/get_posts.php`)
.then(res => res.json())
.then(posts => {
    const post = posts.find(p => p.id == postId);
    if(post){
        const div = document.createElement('div');
        div.className = 'post';
        div.innerHTML = `
            <img src="uploads/${post.image}" alt="">
            <div class="post-content">
                <p><strong>${post.username}</strong></p>
                <p>${post.description}</p>
                <p>Tags: ${post.tags}</p>
                <button class="like-btn" onclick="likePost(${post.id}, this)">❤️ ${post.likes}</button>
            </div>
        `;
        postContainer.appendChild(div);
    }
});

// Carregar comentários
function loadComments() {
    fetch(`api/get_comments.php?post_id=${postId}`)
    .then(res => res.json())
    .then(comments => {
        let commentsDiv = document.getElementById('comments-container');
        if(!commentsDiv){
            commentsDiv = document.createElement('div');
            commentsDiv.id = 'comments-container';
            postContainer.appendChild(commentsDiv);
        }
        commentsDiv.innerHTML = '<h3>Comentários</h3>';
        comments.forEach(c => {
            const p = document.createElement('p');
            p.innerHTML = `<strong>${c.username}:</strong> ${c.comment}`;
            commentsDiv.appendChild(p);
        });
    });
}

loadComments();

// Adicionar comentário
document.getElementById('commentForm').addEventListener('submit', e => {
    e.preventDefault();
    const formData = new FormData(e.target);
    fetch('api/comments.php', {
        method: 'POST',
        body: formData
    }).then(() => {
        e.target.comment.value = '';
        loadComments();
    });
});
// Carregar comentários de um post
function loadComments(postId){
    fetch(`api/get_comments.php?post_id=${postId}`)
    .then(res=>res.json())
    .then(comments=>{
        const list = document.querySelector(`#comments-${postId} .comments-list`);
        list.innerHTML = '';
        comments.forEach(c=>{
            const div = document.createElement('div');
            div.className = 'comment';
            div.innerHTML = `<strong>${c.username}</strong>: ${c.comment}`;
            list.appendChild(div);
        });
    });
}

// Adicionar comentário
function addComment(postId, input){
    const text = input.value.trim();
    if(!text) return;
    fetch('api/add_comment.php', {
        method:'POST',
        headers:{'Content-Type':'application/x-www-form-urlencoded'},
        body:`post_id=${postId}&comment=${encodeURIComponent(text)}`
    }).then(()=>{
        input.value='';
        loadComments(postId);
    });
}
