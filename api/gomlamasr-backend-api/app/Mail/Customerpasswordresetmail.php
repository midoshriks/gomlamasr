<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CustomerPasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $code;
    public string $customerName;

    public function __construct(string $code, string $customerName)
    {
        $this->code         = $code;
        $this->customerName = $customerName;
    }

    public function build()
    {
        return $this
            ->subject('كود إعادة تعيين كلمة المرور')
            ->html("
                <div style='font-family: Arial; direction: rtl; text-align: right;'>
                    <h2>مرحباً {$this->customerName}</h2>
                    <p>كود التحقق الخاص بك:</p>
                    <h1 style='color: #e74c3c; letter-spacing: 5px;'>{$this->code}</h1>
                    <p>صالح لمدة <strong>15 دقيقة</strong> فقط</p>
                    <hr>
                    <small>لو مطلبتش إعادة تعيين كلمة المرور، تجاهل هذا الإيميل</small>
                </div>
            ");
    }
}
