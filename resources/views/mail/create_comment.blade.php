<div style="font-family: Arial, sans-serif; background-color:#ffffff; margin:0; padding:0;">
  <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color:#f8f9fa; padding:24px 0;">
    <tr>
      <td align="center">
        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="600" style="max-width:600px; background:#ffffff; border:1px solid #e9ecef; border-radius:8px; overflow:hidden;">
          <tr>
            <td style="padding:24px 24px 0 24px; text-align:center;">
              <h2 style="margin:0; font-size:24px; color:#212529;">
                @if($isReply)
                  New Reply on Your Comment
                @else
                  New Comment on Your Post
                @endif
              </h2>
              <p style="margin:8px 0 0; color:#6c757d; font-size:14px;">
                {{ $commenter->name }} has {{ $isReply ? 'replied to your comment' : 'commented on your post' }} on {{ config('app.name') }}.
              </p>
            </td>
          </tr>
          <tr>
            <td style="padding:24px;">
              <div style="background-color:#f8f9fa; border:1px solid #e9ecef; border-radius:6px; padding:16px; margin-bottom:16px;">
                <h3 style="margin:0 0 8px 0; font-size:18px; color:#212529;">
                  <a href="{{ config('app.url') }}/posts/{{ $post->id }}" style="color:#0d6efd; text-decoration:none;">
                    {{ $post->title }}
                  </a>
                </h3>
                <p style="margin:0; color:#6c757d; font-size:12px;">
                  By {{ $post->user->name }} • {{ $post->created_at->format('M d, Y') }}
                </p>
              </div>
              
              <div style="background-color:#f1f3f5; border:1px solid #dee2e6; border-radius:6px; padding:16px;">
                <h4 style="margin:0 0 8px 0; font-size:16px; color:#212529;">
                  {{ $commenter->name }}'s {{ $isReply ? 'Reply' : 'Comment' }}:
                </h4>
                <p style="margin:0; color:#495057; font-size:14px; line-height:1.6;">
                  {{ $comment->body }}
                </p>
                <p style="margin:8px 0 0; color:#6c757d; font-size:12px;">
                  {{ $comment->created_at->format('F j, Y \a\t g:i A') }}
                </p>
              </div>
            </td>
          </tr>
          <tr>
            <td align="center" style="padding:0 24px 24px 24px;">
              <a href="{{ config('app.url') }}/posts/{{ $post->id }}" style="display:inline-block; background:#0d6efd; color:#ffffff; text-decoration:none; padding:12px 20px; border-radius:6px; font-size:14px;">
                View Post & Reply
              </a>
            </td>
          </tr>
          <tr>
            <td style="padding:0 24px 24px 24px;">
              <p style="margin:0 0 8px; color:#212529; font-size:14px;">
                @if($isReply)
                  You're receiving this because someone replied to your comment on this post.
                @else
                  You're receiving this because someone commented on your post.
                @endif
              </p>
              <p style="margin:0; color:#6c757d; font-size:12px;">
                Need help? Reply to this email and our team will assist you.
              </p>
            </td>
          </tr>
          <tr>
            <td style="background:#f8f9fa; padding:16px 24px; text-align:center; color:#6c757d; font-size:12px;">
              © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</div>
