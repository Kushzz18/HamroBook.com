{{-- resources/views/books/edit.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Book</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="container mx-auto py-8">
        <div class="bg-white p-8 rounded-lg shadow-lg w-full max-w-2xl mx-auto">
            <h3 class="text-2xl font-semibold mb-6">Edit Book</h3>
            <form method="POST" action="{{ route('books.update', $book->id) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-gray-700 mb-2">Book ISBN:</label>
                        <input type="text" name="book_isbn" value="{{ old('book_isbn', $book->book_isbn) }}" class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Book Name:</label>
                        <input type="text" name="book_name" value="{{ old('book_name', $book->book_name) }}" class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Book Price:</label>
                        <input type="text" name="book_price" value="{{ old('book_price', $book->book_price) }}" class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Book Publication:</label>
                        <input type="text" name="book_publication" value="{{ old('book_publication', $book->book_publication) }}" class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Book Author:</label>
                        <input type="text" name="book_author" value="{{ old('book_author', $book->book_author) }}" class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Book Condition:</label>
                        <select name="book_condition" class="w-full px-4 py-2 border rounded-lg">
                            <option value="Used" {{ old('book_condition', $book->book_condition) == 'Used' ? 'selected' : '' }}>Used</option>
                            <option value="Brand New" {{ old('book_condition', $book->book_condition) == 'Brand New' ? 'selected' : '' }}>Brand New</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Book Quantity:</label>
                        <input type="number" name="book_quantity" value="{{ old('book_quantity', $book->book_quantity) }}" class="w-full px-4 py-2 border rounded-lg">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Book Picture:</label>
                        <input type="file" name="book_pic" class="w-full">
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Category:</label>
                        <select id="category_id" name="category_id" class="w-full px-4 py-2 border rounded-lg">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $book->category_id == $category->id ? 'selected' : '' }}>{{ $category->category_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Subcategory:</label>
                        <select id="subcategory_id" name="subcategory_id" class="w-full px-4 py-2 border rounded-lg">
                            <option value="">Select Subcategory</option>
                            @foreach($subcategories as $subcategory)
                                <option value="{{ $subcategory->id }}" {{ $book->subcategory_id == $subcategory->id ? 'selected' : '' }}>{{ $subcategory->subcategory_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-gray-700 mb-2">Sub-Subcategory:</label>
                        <select id="subsubcategory_id" name="subsubcategory_id" class="w-full px-4 py-2 border rounded-lg">
                            <option value="">Select Sub-Subcategory</option>
                            @foreach($subsubcategories as $subsubcategory)
                                <option value="{{ $subsubcategory->id }}" {{ $book->subsubcategory_id == $subsubcategory->id ? 'selected' : '' }}>{{ $subsubcategory->subsubcategory_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-6 text-center">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg">Update Book</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const categorySelect = document.getElementById('category_id');
        const subcategorySelect = document.getElementById('subcategory_id');
        const subsubcategorySelect = document.getElementById('subsubcategory_id');

        // When category changes, load subcategories
        categorySelect.addEventListener('change', function () {
            const categoryId = this.value;
            fetch(`/admin/categories/${categoryId}/subcategories`)
                .then(response => response.json())
                .then(data => {
                    subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';
                    data.subcategories.forEach(subcat => {
                        subcategorySelect.innerHTML += `<option value="${subcat.id}">${subcat.subcategory_name}</option>`;
                    });
                    subsubcategorySelect.innerHTML = '<option value="">Select Sub-Subcategory</option>';
                });
        });

        // When subcategory changes, load subsubcategories
        subcategorySelect.addEventListener('change', function () {
            const subcategoryId = this.value;
            fetch(`/admin/subcategories/${subcategoryId}/subsubcategories`)
                .then(response => response.json())
                .then(data => {
                    subsubcategorySelect.innerHTML = '<option value="">Select Sub-Subcategory</option>';
                    data.subsubcategories.forEach(subsubcat => {
                        subsubcategorySelect.innerHTML += `<option value="${subsubcat.id}">${subsubcat.subsubcategory_name}</option>`;
                    });
                });
        });
    });
    </script>
</body>
</html>