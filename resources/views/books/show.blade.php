@extends('layouts.app')

@section('title', $book->book_name)

@section('content')
<link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
<script src="https://khalti.com/static/khalti-checkout.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.9-1/crypto-js.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.9-1/hmac-sha256.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/3.1.9-1/enc-base64.min.js"></script>

<div class="container mx-auto p-6">

    
    @if($book->book_status == 0)
        <div class="mb-6 bg-yellow-100 border-l-4 border-yellow-500 text-yellow-800 p-4 rounded flex items-center gap-3 shadow-md animate-pulse">
            <svg class="w-6 h-6 text-yellow-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13 16h-1v-4h-1m1-4h.01m4.218 2.161l-.218-.161C16.163 7.928 14.467 7 12.5 7c-2.485 0-4.5 1.343-4.5 3s2.015 3 4.5 3c1.967 0 3.663-.928 4.5-2.161M12 19v.01"/>
                <circle cx="12" cy="12" r="10"/>
            </svg>
            <div>
                <strong>Unlisted:</strong>
                You must pay a <span class="font-semibold text-blue-800">5% listing fee</span> of the book price to have your product displayed on the website.
                This is a non-refundable administrative fee <b>and is <u>not</u> part of the book sale price.</b>
            </div>
        </div>
    @endif

    <div class="bg-white p-6 rounded-lg shadow-lg">
        {{-- Book Image and Details Container --}}
        <div class="flex flex-col md:flex-row bg-gray-100 p-4 rounded-lg shadow-inner">
            {{-- Book Image --}}
            <div class="flex-shrink-0 md:w-1/3 mb-4 md:mb-0 relative">
                <img 
                    src="{{ asset($book->book_pic) }}" 
                    alt="{{ $book->book_name }}" 
                    class="w-72 h-90 ml-12 object-cover rounded-lg shadow-md border border-gray-300" />


                {{-- Listed/Unlisted Badge on image --}}
                @if($book->book_status == 1)
                    <div class="absolute top-3 left-3">
                        <span class="inline-block bg-green-600 text-white text-xs font-bold px-3 py-1 rounded shadow">
                            Listed
                        </span>
                    </div>
                @else
                    <div class="absolute top-3 left-3">
                        <span class="inline-block bg-red-600 text-white text-xs font-bold px-3 py-1 rounded shadow animate-pulse">
                            Unlisted
                        </span>
                    </div>
                @endif

                {{-- Actions Buttons under image --}}
                <div class="mt-2 flex flex-row gap-4 w-full">
                    <a href="{{ route('books.edit', $book->id) }}"
                    class="bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 w-full text-center transition duration-300">
                        Edit
                    </a>
                    <form action="{{ route('books.destroy', $book->id) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this book?');"
                        class="w-full">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="bg-red-600 text-white py-2 px-4 rounded hover:bg-red-700 w-full transition duration-300">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
            {{-- Book Details --}}
            <div class="md:ml-8 md:w-2/3 mt-4 md:mt-0">
                <h1 class="text-3xl font-extrabold mb-3 text-gray-800">{{ $book->book_name }}</h1>
                <ul class="text-base md:text-lg space-y-1">
                    <li><strong>Author:</strong> <span class="text-gray-700">{{ $book->book_author }}</span></li>
                    <li><strong>Price:</strong> <span class="text-green-700 font-bold">Rs. {{ number_format($book->book_price, 2) }}</span></li>
                    <li><strong>Publication:</strong> <span class="text-gray-700">{{ $book->book_publication }}</span></li>
                    <li><strong>ISBN:</strong> <span class="text-gray-700">{{ $book->book_isbn }}</span></li>
                    <li><strong>Category ID:</strong> <span class="text-gray-700">{{ $book->category_id }}</span></li>
                    <li><strong>Subcategory ID:</strong> <span class="text-gray-700">{{ $book->subcategory_id }}</span></li>
                    <li><strong>Sub-Subcategory ID:</strong> <span class="text-gray-700">{{ $book->subsubcategory_id }}</span></li>
                    <li><strong>Owner Email:</strong> <span class="text-gray-700">{{ $book->owner_email }}</span></li>
                </ul>
            </div>
        </div>
    </div>

   
    @php
        $listingFee = round(0.05 * $book->book_price * 100);
        $listingFeeEsewa = round(0.05 * $book->book_price);
    @endphp

    @if($book->book_status == 0)
        <div class="mt-8 mb-2">
            <button id="khalti-pay-btn"
                    class="bg-purple-600 hover:bg-purple-700 px-6 py-2 text-white rounded">
                Pay with Khalti
            </button>
            <button id="payEsewa" class="bg-green-600 hover:bg-green-700 px-6 py-2 text-white rounded">Pay with eSewa</button>
            <div class="text-xs mt-2 text-blue-600 font-semibold text-center">
                Listing fee: Rs. {{ number_format($book->book_price * 0.05, 2) }} (This charge is for listing your book only)
            </div>
        </div>
    @else
        <div class="mt-8 mb-6 flex items-center justify-start">
            <span class="bg-green-100 text-green-800 px-4 py-2 text-base rounded font-bold shadow">
                Listed on the Website
            </span>
        </div>
    @endif

    

</div>

{{-- ===== Edit Book Modal (unchanged) ===== --}}
   <div id="editModal" class="fixed inset-0 flex items-center justify-center bg-gray-800 bg-opacity-70 z-50 hidden">
        <div class="bg-white p-8 border border-gray-300 shadow-lg rounded-lg w-full max-w-lg relative">
            <button id="closeModal" class="absolute top-4 right-4 text-red-600 text-2xl hover:text-red-700">&times;</button>
            <h3 class="text-xl font-semibold mb-4">Edit Book</h3>
            <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 border border-red-300 text-red-700 rounded-lg">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <!-- Hidden input for owner_email -->
                    <input type="hidden" name="owner_email" value="{{ Auth::user()->email }}">

                    <div>
                        <label for="book_isbn" class="block text-sm font-medium text-gray-700">Book ISBN</label>
                        <input type="text" id="book_isbn" name="book_isbn"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm @error('book_isbn') border-red-500 @enderror"
                            placeholder="Book ISBN" value="{{ old('book_isbn', $book->book_isbn) }}" required>
                        @error('book_isbn')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="book_name" class="block text-sm font-medium text-gray-700">Book Name</label>
                        <input type="text" id="book_name" name="book_name"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm @error('book_name') border-red-500 @enderror"
                            placeholder="Book Name" value="{{ old('book_name', $book->book_name) }}">
                        @error('book_name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="book_price" class="block text-sm font-medium text-gray-700">Book Price</label>
                        <input type="text" id="book_price" name="book_price"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm @error('book_price') border-red-500 @enderror"
                            placeholder="Book Price" value="{{ old('book_price', $book->book_price) }}">
                        @error('book_price')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="book_publication" class="block text-sm font-medium text-gray-700">Book
                            Publication</label>
                        <input type="text" id="book_publication" name="book_publication"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm @error('book_publication') border-red-500 @enderror"
                            placeholder="Book Publication" value="{{ old('book_publication', $book->book_publication) }}">
                        @error('book_publication')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="book_author" class="block text-sm font-medium text-gray-700">Book Author</label>
                        <input type="text" id="book_author" name="book_author"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm @error('book_author') border-red-500 @enderror"
                            placeholder="Book Author" value="{{ old('book_author', $book->book_author) }}">
                        @error('book_author')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="book_condition" class="block text-sm font-medium text-gray-700">Book
                            Condition</label>
                        <select id="book_condition" name="book_condition"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm @error('book_condition') border-red-500 @enderror">
                            <option value="" disabled>Select Condition</option>
                            <option value="used"
                                {{ old('book_condition', $book->book_condition) == 'used' ? 'selected' : '' }}>Used
                            </option>
                            <option value="brand_new"
                                {{ old('book_condition', $book->book_condition) == 'brand_new' ? 'selected' : '' }}>
                                Brand New</option>
                        </select>
                        @error('book_condition')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="book_quantity" class="block text-sm font-medium text-gray-700">Book
                            Quantity</label>
                        <input type="number" id="book_quantity" name="book_quantity"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm @error('book_quantity') border-red-500 @enderror"
                            value="{{ old('book_quantity', $book->book_quantity) }}" min="1" required>
                        @error('book_quantity')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="book_pic" class="block text-sm font-medium text-gray-700">Book Picture</label>
                        <input type="file" id="book_pic" name="book_pic"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm @error('book_pic') border-red-500 @enderror">
                        @error('book_pic')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700">Category</label>
                        <select id="category_id" name="category_id"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm @error('category_id') border-red-500 @enderror"
                            required>
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->category_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="book_subcategories"
                            class="block text-sm font-medium text-gray-700">Subcategory</label>
                        <select id="book_subcategories" name="subcategory_id"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm @error('subcategory_id') border-red-500 @enderror">
                            <option value="">Select Subcategory</option>
                        </select>
                        @error('subcategory_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="book_subsubcategories"
                            class="block text-sm font-medium text-gray-700">Sub-Subcategory</label>
                        <select id="book_subsubcategories" name="subsubcategory_id"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm @error('subsubcategory_id') border-red-500 @enderror">
                            <option value="">Select Sub-Subcategory</option>
                        </select>
                        @error('subsubcategory_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit"
                        class="bg-green-600 text-white py-2 px-4 rounded hover:bg-green-700">Update</button>
                </div>
            </form>
        </div>
    </div>
    
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Modal controls
    let editBtn = document.getElementById('editButton');
    let closeModalBtn = document.getElementById('closeModal');
    if(editBtn && closeModalBtn){
        editBtn.addEventListener('click', function() {
            document.getElementById('editModal').classList.remove('hidden');
        });
        closeModalBtn.addEventListener('click', function() {
            document.getElementById('editModal').classList.add('hidden');
        });
    }

    // Khalti Payment (only initialize if the button is there)
 let khaltiBtn = document.getElementById('khalti-pay-btn');
 if (khaltiBtn) {
    var listingFee = {{ $listingFee }};
    if (listingFee < 1000) {
        khaltiBtn.disabled = true;
        khaltiBtn.textContent = "Listing fee must be at least Rs. 10 to pay by Khalti";
    }
    var config = {
        "publicKey": "9ed57a021eb14300ba5f4617840304df", 
        "productIdentity": "{{ $book->id }}",
        "productName": "{{ $book->book_name }}",
        "productUrl": "{{ url()->current() }}",
        "eventHandler": {
            onSuccess (payload) {
                fetch("{{ route('books.markPaid', $book->id) }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        token: payload.token,
                        amount: listingFee
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) window.location.reload();
                    else alert('Payment failed on server.');
                });
            },
            onError (error) { alert(error.message); },
            onClose () {}
        }
    };
    var checkout = new KhaltiCheckout(config);
    khaltiBtn.onclick = function() {
        if (listingFee < 1000) {
            alert('Listing fee must be at least Rs. 10 to pay by Khalti.');
            return;
        }
        checkout.show({ amount: listingFee });
    };
}

    //Esewa
    let esewaBtn = document.getElementById('payEsewa');
    if (esewaBtn) {
        esewaBtn.addEventListener('click', function() {
            fetch("{{ route('esewa.initiate') }}", {
                method: "POST",
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    //for esewa amount/100
                    amount: {{ $listingFeeEsewa }},
                    book_id: {{ $book->id }}
                })
            })
            .then(res => res.json())
            .then(({data}) => {
                // Debug: see outgoing values
                console.log('eSewa outgoing:', data);
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = data.api_endpoint;
                for (const key in data) {
                    if (key === 'api_endpoint') continue;
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = key;
                    input.value = data[key];
                    form.appendChild(input);
                }
                document.body.appendChild(form);
                form.submit();
            })
            .catch(err => alert('Could not initiate payment. Please try again!'));
        });
    }
});
</script>
@endsection
