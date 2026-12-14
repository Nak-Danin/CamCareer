 <x-mail::message>
     # New Contact Message

     You have received a new inquiry through the CareerHub contact form.

     <x-mail::panel>
         **Sender Information**

         **Name:** {{ $contact->name }}

         **Email:** {{ $contact->email }}

         **Sender Type:** {{ ucfirst($contact->sender_type ?? 'guest') }}

         **Subject:** {{ $contact->subject }}
     </x-mail::panel>

     **Message:**

     {{ $contact->message }}

     ---

     Please review this inquiry and respond to the sender at your earliest convenience.

     Thanks,

     **CareerHub Support Team**
 </x-mail::message>