<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\Review;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class WebController extends Controller
{
    public function home()
    {
        $products = Product::where('is_active', true)->where('is_popular', true)->take(4)->get();
        $promotions = Promotion::where('is_active', true)->latest()->take(2)->get();
        $articles = Article::latest('published_at')->take(3)->get();
        $reviews = Review::where('is_approved', true)->latest()->take(3)->get();
        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->take(5)->get();

        return view('index', compact('products', 'promotions', 'articles', 'reviews', 'faqs'));
    }

    public function about()
    {
        return view('about');
    }

    public function contacts()
    {
        return view('contacts');
    }

    public function articles()
    {
        $articles = Article::latest('published_at')->paginate(9);
        return view('articles', compact('articles'));
    }

    public function article($slug)
    {
        $article = Article::where('slug', $slug)->firstOrFail();
        return view('article', compact('article'));
    }

    public function promotions()
    {
        $promotions = Promotion::where('is_active', true)->latest()->paginate(9);
        return view('promotions', compact('promotions'));
    }

    public function reviews()
    {
        $reviews = Review::where('is_approved', true)->latest()->paginate(8);
        return view('reviews', compact('reviews'));
    }

    public function storeReview(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'text' => 'required|string|max:2000',
        ]);

        $data['user_id'] = auth()->id();
        $data['is_approved'] = false;
        Review::create($data);

        return redirect()->route('reviews')->with('success', 'Спасибо! Отзыв отправлен на модерацию.');
    }

    public function faq()
    {
        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->get();
        return view('faq', compact('faqs'));
    }

    public function sitemap()
    {
        $products = Product::where('is_active', true)->get();
        $articles = Article::all();
        $promotions = Promotion::where('is_active', true)->get();

        return response()->view('sitemap', compact('products', 'articles', 'promotions'))
            ->header('Content-Type', 'text/xml');
    }

    public function catalog(Request $request)
    {
        $query = Product::with('category')->where('is_active', true);

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('short_description', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('pet_type')) {
            $query->where('pet_type', $request->pet_type);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', (int) $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', (int) $request->max_price);
        }

        $sort = $request->input('sort', 'new');

        if ($sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } elseif ($sort === 'name_asc') {
            $query->orderBy('name', 'asc');
        } elseif ($sort === 'name_desc') {
            $query->orderBy('name', 'desc');
        } else {
            $query->latest();
        }

        $products = $query->paginate(12)->appends($request->query());
        $categories = Category::orderBy('name')->get();
        $petTypes = Product::where('is_active', true)->select('pet_type')->distinct()->pluck('pet_type');

        return view('catalog', compact('products', 'categories', 'petTypes', 'sort'));
    }

    public function product($slug)
    {
        $product = Product::with('category')->where('slug', $slug)->where('is_active', true)->firstOrFail();
        $similar = Product::where('is_active', true)
            ->where('id', '!=', $product->id)
            ->where('category_id', $product->category_id)
            ->take(4)
            ->get();

        return view('product', compact('product', 'similar'));
    }

    public function cart()
    {
        $cart = session('cart', []);
        $total = $this->cartTotal($cart);
        return view('cart', compact('cart', 'total'));
    }

    public function cartAdd(Request $request, $id)
    {
        $product = Product::where('is_active', true)->findOrFail($id);
        $quantity = max(1, (int) $request->input('quantity', 1));
        $cart = session('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $quantity;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => (float) $product->price,
                'image' => $product->image,
                'quantity' => $quantity,
            ];
        }

        session(['cart' => $cart]);
        return back()->with('success', 'Товар добавлен в корзину.');
    }

    public function cartUpdate(Request $request, $id)
    {
        $cart = session('cart', []);
        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = max(1, (int) $request->quantity);
        }
        session(['cart' => $cart]);
        return redirect()->route('cart')->with('success', 'Корзина обновлена.');
    }

    public function cartRemove($id)
    {
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);
        return redirect()->route('cart')->with('success', 'Товар удалён из корзины.');
    }

    public function checkout()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('catalog')->with('success', 'Сначала добавьте товары в корзину.');
        }
        $total = $this->cartTotal($cart);
        return view('checkout', compact('cart', 'total'));
    }

    public function orderSave(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('catalog')->with('success', 'Корзина пустая.');
        }

        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'required|string|max:50',
            'city' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'comment' => 'nullable|string|max:2000',
        ]);

        $total = $this->cartTotal($cart);

        DB::transaction(function () use ($data, $cart, $total) {
            $order = Order::create(array_merge($data, [
                'user_id' => auth()->id(),
                'total_amount' => $total,
                'status' => 'Новый',
            ]));

            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['id'],
                    'product_name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);

                Product::where('id', $item['id'])->decrement('stock', $item['quantity']);
            }
        });

        session()->forget('cart');
        return redirect()->route('profile.orders')->with('success', 'Заказ оформлен. Менеджер скоро свяжется с вами.');
    }

    public function profile()
    {
        return view('profile');
    }

    public function profileSave(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'city' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        auth()->user()->update($data);
        return redirect()->route('profile')->with('success', 'Профиль обновлён.');
    }

    public function myOrders()
    {
        $orders = Order::with('items')->where('user_id', auth()->id())->latest()->paginate(10);
        return view('orders', compact('orders'));
    }

    public function orderCancel($id)
    {
        $order = Order::where('user_id', auth()->id())->findOrFail($id);
        $lockedStatuses = ['Выполнен', 'Завершён', 'Завершенный', 'Отменён'];

        if (in_array($order->status, $lockedStatuses, true)) {
            return redirect()->route('profile.orders')->with('success', 'Этот заказ уже нельзя отменить.');
        }

        $order->load('items');
        foreach ($order->items as $item) {
            if ($item->product_id) {
                Product::where('id', $item->product_id)->increment('stock', $item->quantity);
            }
        }

        $order->update(['status' => 'Отменён']);
        return redirect()->route('profile.orders')->with('success', 'Заказ отменён. Товары возвращены на склад.');
    }

    public function admin()
    {
        $this->onlyAdmin();

        $stats = [
            'products' => Product::count(),
            'orders' => Order::count(),
            'users' => User::count(),
            'reviews' => Review::count(),
            'sales' => Order::sum('total_amount'),
        ];
        $orders = Order::latest()->take(6)->get();
        $popular = Product::orderByDesc('stock')->take(5)->get();

        return view('admin', compact('stats', 'orders', 'popular'));
    }

    public function adminProducts()
    {
        $this->onlyAdmin();
        $products = Product::with('category')->latest()->paginate(15);
        return view('admin_products', compact('products'));
    }

    public function adminProductAdd()
    {
        $this->onlyAdmin();
        $categories = Category::orderBy('name')->get();
        $product = new Product();
        $mode = 'create';
        return view('admin_product_form', compact('product', 'categories', 'mode'));
    }

    public function adminProductCreate(Request $request)
    {
        $this->onlyAdmin();
        $data = $this->productData($request);
        $data['slug'] = $this->uniqueSlug(Product::class, $data['name']);
        $data['image'] = $this->uploadImage($request, 'image', 'products') ?: '/assets/img/products/default-treat.png';
        Product::create($data);
        return redirect()->route('admin.products')->with('success', 'Товар добавлен.');
    }

    public function adminProductEdit($id)
    {
        $this->onlyAdmin();
        $product = Product::findOrFail($id);
        $categories = Category::orderBy('name')->get();
        $mode = 'edit';
        return view('admin_product_form', compact('product', 'categories', 'mode'));
    }

    public function adminProductSave(Request $request, $id)
    {
        $this->onlyAdmin();
        $product = Product::findOrFail($id);
        $data = $this->productData($request);
        if ($request->filled('slug')) {
            $data['slug'] = Str::slug($request->slug);
        }
        if ($image = $this->uploadImage($request, 'image', 'products')) {
            $data['image'] = $image;
        }
        $product->update($data);
        return redirect()->route('admin.products')->with('success', 'Товар обновлён.');
    }

    public function adminProductDelete($id)
    {
        $this->onlyAdmin();
        Product::findOrFail($id)->delete();
        return redirect()->route('admin.products')->with('success', 'Товар удалён.');
    }

    public function adminCategories()
    {
        $this->onlyAdmin();
        $categories = Category::withCount('products')->latest()->get();
        return view('admin_categories', compact('categories'));
    }

    public function adminCategoryCreate(Request $request)
    {
        $this->onlyAdmin();
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);
        $data['slug'] = $this->uniqueSlug(Category::class, $data['name']);
        Category::create($data);
        return back()->with('success', 'Категория добавлена.');
    }

    public function adminCategorySave(Request $request, $id)
    {
        $this->onlyAdmin();
        $category = Category::findOrFail($id);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ]);
        $data['slug'] = $data['slug'] ? Str::slug($data['slug']) : $category->slug;
        $category->update($data);
        return back()->with('success', 'Категория обновлена.');
    }

    public function adminCategoryDelete($id)
    {
        $this->onlyAdmin();
        Category::findOrFail($id)->delete();
        return back()->with('success', 'Категория удалена.');
    }

    public function adminOrders()
    {
        $this->onlyAdmin();
        $orders = Order::with('user')->latest()->paginate(15);
        return view('admin_orders', compact('orders'));
    }

    public function adminOrder($id)
    {
        $this->onlyAdmin();
        $order = Order::with('items', 'user')->findOrFail($id);
        return view('admin_order', compact('order'));
    }

    public function adminOrderStatus(Request $request, $id)
    {
        $this->onlyAdmin();
        $data = $request->validate(['status' => 'required|string|max:255']);
        Order::findOrFail($id)->update($data);
        return back()->with('success', 'Статус заказа изменён.');
    }

    public function adminArticles()
    {
        $this->onlyAdmin();
        $articles = Article::latest()->paginate(15);
        return view('admin_articles', compact('articles'));
    }

    public function adminArticleAdd()
    {
        $this->onlyAdmin();
        $article = new Article();
        $mode = 'create';
        return view('admin_article_form', compact('article', 'mode'));
    }

    public function adminArticleCreate(Request $request)
    {
        $this->onlyAdmin();
        $data = $this->articleData($request);
        $data['slug'] = $this->uniqueSlug(Article::class, $data['title']);
        $data['image'] = $this->uploadImage($request, 'image', 'articles') ?: '/assets/img/articles/care-1.png';
        Article::create($data);
        return redirect()->route('admin.articles')->with('success', 'Статья добавлена.');
    }

    public function adminArticleEdit($id)
    {
        $this->onlyAdmin();
        $article = Article::findOrFail($id);
        $mode = 'edit';
        return view('admin_article_form', compact('article', 'mode'));
    }

    public function adminArticleSave(Request $request, $id)
    {
        $this->onlyAdmin();
        $article = Article::findOrFail($id);
        $data = $this->articleData($request);
        if ($request->filled('slug')) {
            $data['slug'] = Str::slug($request->slug);
        }
        if ($image = $this->uploadImage($request, 'image', 'articles')) {
            $data['image'] = $image;
        }
        $article->update($data);
        return redirect()->route('admin.articles')->with('success', 'Статья обновлена.');
    }

    public function adminArticleDelete($id)
    {
        $this->onlyAdmin();
        Article::findOrFail($id)->delete();
        return back()->with('success', 'Статья удалена.');
    }

    public function adminPromotions()
    {
        $this->onlyAdmin();
        $promotions = Promotion::latest()->paginate(15);
        return view('admin_promotions', compact('promotions'));
    }

    public function adminPromotionAdd()
    {
        $this->onlyAdmin();
        $promotion = new Promotion();
        $mode = 'create';
        return view('admin_promotion_form', compact('promotion', 'mode'));
    }

    public function adminPromotionCreate(Request $request)
    {
        $this->onlyAdmin();
        $data = $this->promotionData($request);
        $data['slug'] = $this->uniqueSlug(Promotion::class, $data['title']);
        $data['image'] = $this->uploadImage($request, 'image', 'banners') ?: '/assets/img/banners/promo-delivery.png';
        Promotion::create($data);
        return redirect()->route('admin.promotions')->with('success', 'Акция добавлена.');
    }

    public function adminPromotionEdit($id)
    {
        $this->onlyAdmin();
        $promotion = Promotion::findOrFail($id);
        $mode = 'edit';
        return view('admin_promotion_form', compact('promotion', 'mode'));
    }

    public function adminPromotionSave(Request $request, $id)
    {
        $this->onlyAdmin();
        $promotion = Promotion::findOrFail($id);
        $data = $this->promotionData($request);
        if ($request->filled('slug')) {
            $data['slug'] = Str::slug($request->slug);
        }
        if ($image = $this->uploadImage($request, 'image', 'banners')) {
            $data['image'] = $image;
        }
        $promotion->update($data);
        return redirect()->route('admin.promotions')->with('success', 'Акция обновлена.');
    }

    public function adminPromotionDelete($id)
    {
        $this->onlyAdmin();
        Promotion::findOrFail($id)->delete();
        return back()->with('success', 'Акция удалена.');
    }

    public function adminReviews()
    {
        $this->onlyAdmin();
        $reviews = Review::latest()->paginate(20);
        return view('admin_reviews', compact('reviews'));
    }

    public function adminReviewStatus($id)
    {
        $this->onlyAdmin();
        $review = Review::findOrFail($id);
        $review->update(['is_approved' => !$review->is_approved]);
        return back()->with('success', 'Статус отзыва изменён.');
    }

    public function adminReviewDelete($id)
    {
        $this->onlyAdmin();
        Review::findOrFail($id)->delete();
        return back()->with('success', 'Отзыв удалён.');
    }

    public function adminFaq()
    {
        $this->onlyAdmin();
        $faqs = Faq::orderBy('sort_order')->get();
        return view('admin_faq', compact('faqs'));
    }

    public function adminFaqCreate(Request $request)
    {
        $this->onlyAdmin();
        Faq::create($request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'sort_order' => 'nullable|integer',
        ]));
        return back()->with('success', 'Вопрос добавлен.');
    }

    public function adminFaqSave(Request $request, $id)
    {
        $this->onlyAdmin();
        $data = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'sort_order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);
        $data['is_active'] = $request->has('is_active');
        Faq::findOrFail($id)->update($data);
        return back()->with('success', 'FAQ обновлён.');
    }

    public function adminFaqDelete($id)
    {
        $this->onlyAdmin();
        Faq::findOrFail($id)->delete();
        return back()->with('success', 'FAQ удалён.');
    }

    public function adminSettings()
    {
        $this->onlyAdmin();
        $settings = SiteSetting::pluck('value', 'key')->toArray();
        return view('admin_settings', compact('settings'));
    }

    public function adminSettingsSave(Request $request)
    {
        $this->onlyAdmin();
        foreach ($request->except('_token') as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value, 'group' => 'main']);
        }
        return back()->with('success', 'Настройки сохранены.');
    }

    private function onlyAdmin()
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Доступ только для администратора.');
        }
    }

    private function cartTotal($cart)
    {
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    private function productData(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'nullable|exists:categories,id',
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'short_description' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'composition' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'weight' => 'nullable|string|max:255',
            'stock' => 'required|integer|min:0',
            'pet_type' => 'required|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'image' => 'nullable|image|max:4096',
        ]);
        $data['is_popular'] = $request->has('is_popular');
        $data['is_active'] = $request->has('is_active');
        return $data;
    }

    private function articleData(Request $request)
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string',
            'content' => 'nullable|string',
            'published_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'image' => 'nullable|image|max:4096',
        ]);
    }

    private function promotionData(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string',
            'description' => 'nullable|string',
            'discount_label' => 'nullable|string|max:255',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'image' => 'nullable|image|max:4096',
        ]);
        $data['is_active'] = $request->has('is_active');
        return $data;
    }

    private function uniqueSlug($modelClass, $title)
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 2;
        while ($modelClass::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i;
            $i++;
        }
        return $slug;
    }

    private function uploadImage(Request $request, $field, $folder)
    {
        if (!$request->hasFile($field)) {
            return null;
        }

        $file = $request->file($field);
        $name = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
        $destination = public_path('assets/img/' . $folder);

        if (!is_dir($destination)) {
            mkdir($destination, 0775, true);
        }

        $file->move($destination, $name);
        return '/assets/img/' . $folder . '/' . $name;
    }
}
