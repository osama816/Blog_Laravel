 <div style="font-family: Arial, sans-serif; background-color:#ffffff; margin:0; padding:0;">
   <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color:#f8f9fa; padding:24px 0;">
     <tr>
       <td align="center">
         <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="600" style="max-width:600px; background:#ffffff; border:1px solid #e9ecef; border-radius:8px; overflow:hidden;">
           <tr>
             <td style="padding:24px 24px 0 24px; text-align:center;">
               <h2 style="margin:0; font-size:24px; color:#212529;">
                 New Post Created
               </h2>
               <p style="margin:8px 0 0; color:#6c757d; font-size:14px;">
                 Your post has been created successfully on {{ config('app.name') }}.
               </p>
             </td>
           </tr>
           <tr>
             <td align="center" style="padding:24px;">
               <div style="display:inline-block; background-color:#f1f3f5; color:#212529; border:1px solid #dee2e6; border-radius:6px; padding:16px 24px; font-size:16px; font-weight:bold;">
                 {{ $post->title ?? 'Untitled Post' }}
               </div>
               <p style="margin:16px 0 0; color:#6c757d; font-size:12px;">
                 You can view your post using the button below.
               </p>
             </td>
           </tr>
           <tr>
             <td align="center" style="padding:0 24px 24px 24px;">
               <a href="{{ isset($post) ? 'http://127.0.0.1:8000/posts/' . $post->id : 'http://127.0.0.1:8000/' }}" style="display:inline-block; background:#0d6efd; color:#ffffff; text-decoration:none; padding:12px 20px; border-radius:6px; font-size:14px;">
                 View Post
               </a>
             </td>
           </tr>
           <tr>
             <td style="padding:0 24px 24px 24px;">
               <p style="margin:0 0 8px; color:#212529; font-size:14px;">
                 If you did not create this post, you can safely ignore this email.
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
