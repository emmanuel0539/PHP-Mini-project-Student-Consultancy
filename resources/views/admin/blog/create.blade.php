<h2>Create Blog Post</h2>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<form action="{{ url('/admin/blog/store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="text" name="title" placeholder="Post Title" required><br><br>

    <textarea name="content" placeholder="Write your post..." rows="8" required></textarea><br><br>

    <input type="text" name="category" placeholder="Category"><br><br>

    <label>Featured Image:</label>
    <input type="file" name="featured_image"><br><br>

    <input type="text" name="meta_title" placeholder="Meta Title"><br><br>
    <input type="text" name="meta_description" placeholder="Meta Description"><br><br>

    <button type="submit">Publish</button>
</form>
