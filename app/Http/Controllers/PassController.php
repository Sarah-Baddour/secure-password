<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PassController extends Controller
{
  public function checkPassword(Request $request){
    // التأكد من ان هنالك قيمه مدخلة لكلمة السر
     $request->validate([
            'password' => 'required',
        ]);
      //تخزين القيمه في متغير

        $inputPassword = (int) $request->password;
        // حساب الوقت الحالي
        $hour   = now()->hour;
        $minute = now()->minute;

        //كتابه القاعدة الرياضيه لحساب كلمةالمرور الصحيحة

       $expectPassword = $hour*1/2 + $minute*10;
        //من اجل التاكد من عدم استخام كلمه المرور مرتين وراء بعضهما
        $lastPassword = session('last_password');

        if ($lastPassword === $expectPassword) {
            return back()->withErrors([
                'password' => 'Password already used'
            ]);
        }
        // حالة المطابقة صحيحة

        if ($inputPassword === $expectPassword) {
            session(['last_password' => $expectPassword]);
            return back()->with('success', 'Login Success');
        }
        //حالة مطابقة خطأ
        return back()->withErrors([
            'password' => 'Wrong Password'
        ]);
  }
}
