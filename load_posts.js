// Função para carregar posts
function loadPosts(containerId, query = '') {
    let url = 'api/get_posts.php';
    if(query) url = `api/search.php?q=${encodeURIComponent(query)}`;

    fetch(url)
    .then(res => res.json())
    .then(posts => {
        const container = document.getElementById(containerId);
        container.innerHTML = ''; // limpa container
        posts.forEach(post => {
            const div = document.createElement('div');
            div.className = 'post';
            div.innerHTML = `
                <img src="uploads/${post.image}" alt="">
                <div class="post-content">
                    <p><strong>${post.username}</strong></p>
                    <p>${post.description}</p>
                    <p>Tags: ${post.tags}</p>
                    <button class="like-btn" onclick="likePost(${post.id}, this)">❤️ ${post.likes}</button>
                    <a href="post.html?id=${post.id}">Comentários</a>
                </div>
            `;
            container.appendChild(div);
        });
    });
}

// Curtir post
function likePost(postId, btn) {
    fetch('api/like.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `post_id=${postId}`
    })
    .then(() => {
        let count = parseInt(btn.innerText.split(' ')[1]);
        btn.innerText = `❤️ ${count + 1}`;
    });
}

// Carrega feed principal
if(document.getElementById('posts-container')) {
    loadPosts('posts-container');
}

// Carrega explore com busca
if(document.getElementById('explore-container')){
    const form = document.getElementById('searchForm');
    form.addEventListener('submit', e => {
        e.preventDefault();
        const query = form.q.value;
        loadPosts('explore-container', query);
    });
}
