<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family: Arial, sans-serif; background: #FFF5FA; padding: 24px;">
    <div style="max-width: 480px; margin: 0 auto; background: #ffffff; border-radius: 12px; padding: 24px;">
        <h2 style="color: #1A1A1A;">New Review Submitted</h2>
        <p style="color: #5C5C5C;">A customer left a review for <strong>{{ $review->product->name }}</strong>.</p>

        <div style="background: #FFBEE6; border-radius: 8px; padding: 16px; margin: 16px 0;">
            <p style="margin: 0; font-weight: bold;">{{ $review->customer_name }}</p>
            <p style="margin: 4px 0; color: #E0459E;">
                {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
            </p>
            @if($review->comment)
                <p style="margin: 8px 0 0; color: #1A1A1A;">{{ $review->comment }}</p>
            @endif
        </div>

        <p style="color: #5C5C5C; font-size: 14px;">This review is currently <strong>pending</strong> and won't be shown publicly until you approve it in the admin panel.</p>

        <a href="{{ url('/admin/products/' . $review->product_id . '/edit') }}" style="display: inline-block; margin-top: 16px; background: #FF64BE; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: bold;">
            Review in Admin
        </a>
    </div>
</body>
</html>