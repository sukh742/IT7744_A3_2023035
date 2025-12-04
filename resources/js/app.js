import './bootstrap';

let currentUser = null;

document.addEventListener('DOMContentLoaded', async () => {
    await fetchCurrentUser();
    renderApp();

    // Add event listener for Admin Posts link
    const adminPostsNavLink = document.getElementById('admin-posts-nav-link');
    if (adminPostsNavLink) {
        adminPostsNavLink.addEventListener('click', (e) => {
            e.preventDefault();
            window.location.hash = '#admin-posts';
            renderApp(); // Re-render app to show admin posts
        });
    }
});

const fetchCurrentUser = async () => {
    try {
        const response = await fetch('/api/user', {
            headers: { 'Accept': 'application/json' },
        });
        if (response.ok) {
            currentUser = await response.json();
        } else {
            currentUser = null;
        }
    } catch (error) {
        currentUser = null;
        console.error('Error fetching current user:', error);
    }
};

const renderApp = () => {
    const appDiv = document.getElementById('app'); // Get the app div inside the container
    const authLinksDiv = document.getElementById('auth-links');

    // Reset display for nav links
    document.getElementById('posts-nav-link').style.display = 'none';
    document.getElementById('user-management-nav-link').style.display = 'none';
    document.getElementById('admin-posts-nav-link').style.display = 'none';

    if (currentUser) {
        authLinksDiv.innerHTML = `
            <span>Welcome, ${currentUser.username}</span>
            <button id="logout-btn">Logout</button>
        `;
        document.getElementById('logout-btn').addEventListener('click', handleLogout);

        document.getElementById('posts-nav-link').style.display = 'block';
        if (currentUser.role === 'admin') {
            document.getElementById('user-management-nav-link').style.display = 'block';
            document.getElementById('admin-posts-nav-link').style.display = 'block';
        }

        // Determine what to render based on hash or default
        const currentHash = window.location.hash;
        if (currentUser.role === 'admin' && currentHash === '#admin-posts') {
            renderAdminPosts();
        } else if (currentUser.role === 'admin' && currentHash === '#users') {
            renderUserManagement();
        }
        else {
            appDiv.innerHTML = `
                <div class="header">
                    <h1>Your Posts</h1>
                </div>
                <div id="content"></div>
            `;
            renderPosts();
        }
    } else {
        authLinksDiv.innerHTML = `
            <a href="/login">Login</a>
            <a href="/register">Register</a>
        `;
        appDiv.innerHTML = `
            <div class="header">
                <h1>Welcome to the CMS</h1>
            </div>
            <p>Please login or register to see the content.</p>
        `;
    }
};

const renderPosts = async () => {
    const contentDiv = document.getElementById('content');
    try {
        const response = await fetch('/api/posts', {
            headers: { 'Accept': 'application/json' },
        });

        if (!response.ok) {
            if (response.status === 401) {
                // This should not happen if fetchCurrentUser worked, but as a fallback
                window.location.href = '/login';
            }
            throw new Error('Network response was not ok');
        }

        const data = await response.json();
        const posts = data.data;

        let postsHtml = `
            <div class="create-post-form">
                <h2>Create New Post</h2>
                <form id="create-post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="title">Title</label>
                        <input type="text" id="title" name="title" required minlength="3" maxlength="100">
                        <div class="error-message" id="title-error"></div>
                    </div>
                    <div class="form-group">
                        <label for="body">Body</label>
                        <textarea id="body" name="body" required minlength="10"></textarea>
                        <div class="error-message" id="body-error"></div>
                    </div>
                    <div class="form-group">
                        <label for="image">Image</label>
                        <input type="file" id="image" name="image" accept="image/*">
                    </div>
                    <button type="submit">Create Post</button>
                </form>
            </div>
        `;

        postsHtml += '<div class="posts-list">';
        if (posts.length === 0) {
            postsHtml += '<p>You have not created any posts yet.</p>';
        }

        posts.forEach(post => {
            postsHtml += `
                <div class="post" id="post-${post.id}">
                    <h2>${post.title}</h2>
                    <p>By ${post.user.username}</p>
                    ${post.image_path ? `<img src="/storage/${post.image_path}" alt="${post.title}" style="max-width: 100%; height: auto;">` : ''}
                    <p>${post.body}</p>
            `;
            if (currentUser && (currentUser.id === post.user_id || currentUser.role === 'admin')) {
                postsHtml += `
                    <div class="actions">
                        <button class="edit-btn" data-id="${post.id}">Edit</button>
                        <button class="delete-btn" data-id="${post.id}">Delete</button>
                    </div>
                `;
            }
            postsHtml += '</div>';
        });
        postsHtml += '</div>';

        contentDiv.innerHTML = postsHtml;

        document.getElementById('create-post').addEventListener('submit', handleCreatePost);
        document.querySelectorAll('.delete-btn').forEach(btn => btn.addEventListener('click', handleDeletePost));
        document.querySelectorAll('.edit-btn').forEach(btn => btn.addEventListener('click', handleEditPost));

    } catch (error) {
        contentDiv.innerHTML = '<p>Error loading posts.</p>';
        console.error('Error fetching posts:', error);
    }
};

const handleCreatePost = async (event) => {
    event.preventDefault();
    const form = event.target;
    // Client-side validation
    let isValid = true;
    document.getElementById('title-error').textContent = '';
    document.getElementById('body-error').textContent = '';

    const titleInput = form.querySelector('#title');
    const bodyInput = form.querySelector('#body');

    if (titleInput.value.length < 3) {
        document.getElementById('title-error').textContent = 'Title must be at least 3 characters long.';
        isValid = false;
    }

    if (bodyInput.value.length < 10) {
        document.getElementById('body-error').textContent = 'Body must be at least 10 characters long.';
        isValid = false;
    }

    if (!isValid) {
        return;
    }

    const formData = new FormData(form);
    // Add CSRF token to FormData
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

    try {
        const response = await fetch('/api/posts', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                // 'Content-Type': 'multipart/form-data' is automatically set by fetch when using FormData
            },
            body: formData,
        });

        if (!response.ok) {
            const errorData = await response.json();
            if (response.status === 401) {
                alert('You must be logged in to create a post.');
                window.location.href = '/login';
            } else if (response.status === 422) {
                // Handle validation errors
                console.error('Validation errors:', errorData.errors);
                alert('Validation errors: ' + JSON.stringify(errorData.errors));
            } else {
                throw new Error('Network response was not ok');
            }
            return;
        }

        renderPosts(); // Re-render posts on success

    } catch (error) {
        console.error('Error creating post:', error);
    }
};

const handleDeletePost = async (event) => {
    const postId = event.target.dataset.id;
    if (!confirm('Are you sure you want to delete this post?')) {
        return;
    }

    try {
        const response = await fetch(`/api/posts/${postId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            },
        });

        if (!response.ok) {
            throw new Error('Failed to delete post.');
        }
        
        document.getElementById(`post-${postId}`).remove();

    } catch (error) {
        console.error('Error deleting post:', error);
        alert('Failed to delete post.');
    }
};

const handleEditPost = async (event) => {
    const postId = event.target.dataset.id;
    const postElement = document.getElementById(`post-${postId}`);

    try {
        const response = await fetch(`/api/posts/${postId}`);
        if (!response.ok) {
            throw new Error('Could not fetch post details.');
        }
        const post = await response.json();
        
        const editFormHtml = `
            <form id="edit-form-${postId}" class="edit-post-form" enctype="multipart/form-data">
                <h3>Editing Post</h3>
                <div class="form-group">
                    <label for="edit-title-${postId}">Title</label>
                    <input type="text" id="edit-title-${postId}" name="title" value="${post.title}" required minlength="3" maxlength="100">
                </div>
                <div class="form-group">
                    <label for="edit-body-${postId}">Body</label>
                    <textarea id="edit-body-${postId}" name="body" required minlength="10">${post.body}</textarea>
                </div>
                <div class="form-group">
                    <label for="edit-image-${postId}">Current Image</label>
                    ${post.image_path ? `<img src="/storage/${post.image_path}" alt="${post.title}" style="max-width: 100px; height: auto; display: block; margin-bottom: 10px;">` : '<p>No image</p>'}
                    <input type="file" id="edit-image-${postId}" name="image" accept="image/*">
                    ${post.image_path ? `<label><input type="checkbox" name="remove_image" value="1"> Remove current image</label>` : ''}
                </div>
                <button type="submit">Save</button>
                <button type="button" class="cancel-edit-btn" data-id="${postId}">Cancel</button>
            </form>
        `;
        postElement.innerHTML = editFormHtml;
        postElement.querySelector('.cancel-edit-btn').addEventListener('click', () => renderPosts()); // A simple cancel is to re-render everything
        postElement.querySelector(`#edit-form-${postId}`).addEventListener('submit', (e) => handleUpdatePost(e, postId));

    } catch (error) {
        console.error('Error showing edit form:', error);
        alert('Could not load post for editing.');
    }
};

const handleUpdatePost = async (event, postId) => {
    event.preventDefault();
    const form = event.target;
    const formData = new FormData(form);
    // Add CSRF token to FormData
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    // For PUT requests with FormData, Laravel expects _method field
    formData.append('_method', 'PUT');

    try {
        const response = await fetch(`/api/posts/${postId}`, {
            method: 'POST', // Use POST for FormData with _method=PUT
            headers: {
                'Accept': 'application/json',
            },
            body: formData,
        });

        if (!response.ok) {
            throw new Error('Failed to update post.');
        }

        renderPosts(); // Re-render all posts to show the update

    } catch (error) {
        console.error('Error updating post:', error);
        alert('Failed to update post.');
    }
};

const handleLogout = async () => {
    try {
        await fetch('/logout', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            },
        });
        currentUser = null;
        window.location.href = '/';
    } catch (error) {
        console.error('Logout failed:', error);
    }
};

const renderUserManagement = async () => {
    const userManagementContainer = document.createElement('div');
    userManagementContainer.id = 'user-management';
    document.getElementById('content').appendChild(userManagementContainer); // Use content div here

    try {
        const response = await fetch('/api/users', {
            headers: { 'Accept': 'application/json' },
        });
        if (!response.ok) {
            throw new Error('Could not fetch users.');
        }
        const users = await response.json();

        let usersHtml = '<h2>User Management</h2>';
        usersHtml += '<table class="user-table">';
        usersHtml += '<thead><tr><th>Username</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead>';
        usersHtml += '<tbody>';

        users.forEach(user => {
            usersHtml += `
                <tr id="user-${user.id}">
                    <td>${user.username}</td>
                    <td>${user.email}</td>
                    <td>
                        <select class="role-select" data-id="${user.id}" ${currentUser.id === user.id ? 'disabled' : ''}>
                            <option value="user" ${user.role === 'user' ? 'selected' : ''}>User</option>
                            <option value="admin" ${user.role === 'admin' ? 'selected' : ''}>Admin</option>
                        </select>
                    </td>
                    <td>
                        ${currentUser.id !== user.id ? `<button class="delete-user-btn" data-id="${user.id}">Delete</button>` : 'N/A'}
                    </td>
                </tr>
            `;
        });

        usersHtml += '</tbody></table>';
        userManagementContainer.innerHTML = usersHtml;

        document.querySelectorAll('.delete-user-btn').forEach(btn => btn.addEventListener('click', handleDeleteUser));
        document.querySelectorAll('.role-select').forEach(select => select.addEventListener('change', handleUpdateUserRole));

    } catch (error) {
        console.error('Error rendering user management:', error);
        userManagementContainer.innerHTML = '<p>Could not load users.</p>';
    }
};

const handleDeleteUser = async (event) => {
    const userId = event.target.dataset.id;
    if (!confirm('Are you sure you want to delete this user?')) {
        return;
    }

    try {
        const response = await fetch(`/api/users/${userId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            },
        });

        if (!response.ok) {
            throw new Error('Failed to delete user.');
        }
        
        document.getElementById(`user-${userId}`).remove();

    } catch (error) {
        console.error('Error deleting user:', error);
        alert('Failed to delete user.');
    }
};

const handleUpdateUserRole = async (event) => {
    const userId = event.target.dataset.id;
    const newRole = event.target.value;

    try {
        const response = await fetch(`/api/users/${userId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            },
            body: JSON.stringify({ role: newRole }),
        });

        if (!response.ok) {
            throw new Error('Failed to update user role.');
        }

        alert('User role updated successfully.');

    } catch (error) {
        console.error('Error updating user role:', error);
        alert('Failed to update user role.');
        renderUserManagement(); // Re-render to reset the dropdown on failure
    }
};

const renderAdminPosts = async () => {
    const appDiv = document.getElementById('app');
    appDiv.innerHTML = `
        <div class="header">
            <h1>Manage All Posts</h1>
        </div>
        <div id="admin-posts-content">Loading posts...</div>
    `;
    const adminPostsContentDiv = document.getElementById('admin-posts-content');

    try {
        const response = await fetch('/api/admin/posts', {
            headers: { 'Accept': 'application/json' },
        });

        if (!response.ok) {
            throw new Error('Failed to fetch admin posts.');
        }

        const data = await response.json();
        const posts = data.data; // Assuming API returns { data: [...] }

        let postsHtml = '<div class="posts-list">';
        if (posts.length === 0) {
            postsHtml += '<p>No posts available.</p>';
        }

        posts.forEach(post => {
            postsHtml += `
                <div class="post" id="admin-post-${post.id}">
                    <h2>${post.title}</h2>
                    <p>By ${post.user.username}</p>
                    ${post.image_path ? `<img src="/storage/${post.image_path}" alt="${post.title}" style="max-width: 100%; height: auto;">` : ''}
                    <p>${post.body}</p>
                    <div class="actions">
                        <button class="admin-edit-btn" data-id="${post.id}">Edit</button>
                        <button class="admin-delete-btn" data-id="${post.id}">Delete</button>
                    </div>
                </div>
            `;
        });
        postsHtml += '</div>';
        adminPostsContentDiv.innerHTML = postsHtml;

        // Add event listeners for edit and delete buttons
        document.querySelectorAll('.admin-edit-btn').forEach(btn => btn.addEventListener('click', handleAdminEditPost));
        document.querySelectorAll('.admin-delete-btn').forEach(btn => btn.addEventListener('click', handleAdminDeletePost));

    } catch (error) {
        console.error('Error fetching admin posts:', error);
        adminPostsContentDiv.innerHTML = '<p>Error loading posts for administration.</p>';
    }
};

const handleAdminEditPost = async (event) => {
    const postId = event.target.dataset.id;
    // Implement admin-specific edit logic, possibly redirecting to a form or showing a modal
    alert(`Admin Edit Post ID: ${postId}`);
    // For now, just an alert. In a real app, you'd load an edit form.
};

const handleAdminDeletePost = async (event) => {
    const postId = event.target.dataset.id;
    if (!confirm('Are you sure you want to delete this post as an admin?')) {
        return;
    }

    try {
        const response = await fetch(`/api/admin/posts/${postId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
            },
        });

        if (!response.ok) {
            throw new Error('Failed to delete post as admin.');
        }
        
        document.getElementById(`admin-post-${postId}`).remove();
        alert('Post deleted successfully by admin.');

    } catch (error) {
        console.error('Error deleting post as admin:', error);
        alert('Failed to delete post as admin.');
    }
};