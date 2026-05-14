<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

use App\Models\Hero;
use App\Models\FeaturedProperty;
use App\Models\ClientsTestimony;
use App\Models\Footer;
use App\Models\About;
use App\Models\Inquiry;
use App\Models\Agent;
use App\Models\NewsletterSubscriber;
use App\Models\Testimonial;
use App\Models\Team;

class FrontendController extends Controller
{
    /**
     * Homepage
     */
   public function home()
{
    $hero = Hero::where('is_active', 1)->first();

    $featuredProperties = FeaturedProperty::
        all();


     $clientsTestimony = ClientsTestimony::latest()
     ->limit(6)
     ->get();


    $about = About::where('is_active', 1)->first();

    $teams = Team::latest()
        ->take(6)
        ->get();

    $agents = Agent::latest()
        ->take(6)
        ->get();

     $footer = Footer::first();

    return view('welcome', [
        'hero' => $hero,
        'featuredProperties' => $featuredProperties,
        'about' => $about,
        'teams' => $teams,
          'clientsTestimony' => $clientsTestimony,
        'agents' => $agents,
        'footer' => $footer
    ]);
}
public function newsletterSubscribe(Request $request)
{
    $request->validate([
        'email' => 'required|email|unique:newsletter_subscribers,email',
    ], [
        'email.unique' => 'This email is already subscribed.',
        'email.required' => 'Email field is required.',
        'email.email' => 'Enter a valid email address.',
    ]);

    NewsletterSubscriber::create([
        'email' => $request->email,
    ]);
    return back()->with('success', 'Subscribed successfully!');

}

    /**
     * Properties Page
     */

    /**
     * Properties Page
     */
    public function properties(Request $request)
    {
        $query = FeaturedProperty::where('is_active', true);

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by minimum price
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        // Filter by maximum price
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Filter by bedrooms
        if ($request->filled('bedrooms')) {
            $query->where('bedrooms', '>=', $request->bedrooms);
        }

        // Filter by bathrooms
        if ($request->filled('bathrooms')) {
            $query->where('bathrooms', '>=', $request->bathrooms);
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->where(
                'location',
                'LIKE',
                '%' . $request->location . '%'
            );
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%")
                    ->orWhere('location', 'LIKE', "%{$search}%");
            });
        }

        // Sorting
        switch ($request->get('sort_by')) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;

            case 'price_high':
                $query->orderBy('price', 'desc');
                break;

            case 'oldest':
                $query->oldest();
                break;

            default:
                $query->latest();
                break;
        }

        // Paginate
        $properties = $query->select(
            'id',
            'title',
            'slug',
            'price',
            'image',
            'location',
            'bedrooms',
            'bathrooms',
            'area',
            'type',
            'status'
        )
            ->paginate(12)
            ->withQueryString();

        // Property Types
        $propertyTypes = FeaturedProperty::where('is_active', true)
            ->distinct()
            ->pluck('type');

        return view(
            'frontend.properties',
            compact('properties', 'propertyTypes')
        );
    }

    /**
     * Property Details
     */
    public function propertyDetails($slug)
    {
        $property = FeaturedProperty::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Related Properties
        $relatedProperties = FeaturedProperty::where('id', '!=', $property->id)
            ->where('is_active', true)
            ->where(function ($query) use ($property) {
                $query->where('type', $property->type)
                    ->orWhere(
                        'location',
                        'LIKE',
                        '%' . $property->location . '%'
                    );
            })
            ->select(
                'id',
                'title',
                'slug',
                'price',
                'image',
                'location',
                'bedrooms',
                'bathrooms',
                'area',
                'type'
            )
            ->latest()
            ->take(4)
            ->get();

        // SEO Meta
        $metaTitle = $property->title . ' - ' . config('app.name');

        $metaDescription = substr(
            strip_tags($property->description),
            0,
            160
        );

        $metaImage = $property->image
            ? asset('storage/' . $property->image)
            : asset('images/default-property.jpg');

        return view('frontend.property-details', compact(
            'property',
            'relatedProperties',
            'metaTitle',
            'metaDescription',
            'metaImage'
        ));
    }

    /**
     * About Page
     */
    public function about()
    {
        $about = About::where('is_active', true)->first();

        // Testimonials
        $testimonials = Cache::remember(
            'active_testimonials',
            3600,
            function () {
                return Testimonial::where('is_active', true)
                    ->select(
                        'id',
                        'name',
                        'position',
                        'content',
                        'image',
                        'rating'
                    )
                    ->latest()
                    ->take(6)
                    ->get();
            }
        );

        // Agents
        $agents = Agent::where('is_active', true)
            ->latest()
            ->get();

        return view('frontend.about', compact(
            'about',
            'testimonials',
            'agents'
        ));
    }

    /**
     * Inquiry Page
     */
    public function inquiry()
    {
        $inquiry = Inquiry::first();

        return view('frontend.inquiry', compact('inquiry'));
    }

    /**
     * Submit Inquiry Form
     */
    public function submitInquiryForm(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        Inquiry::create($validated);

        return back()->with(
            'success',
            'Thank you for contacting us! We will get back to you soon.'
        );
    }

    /**
     * Featured Properties AJAX
     */
    public function getFeaturedProperties()
    {
        $featuredProperties = FeaturedProperty::where('is_active', true)
            ->latest()
            ->take(6)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $featuredProperties,
        ]);
    }
}
