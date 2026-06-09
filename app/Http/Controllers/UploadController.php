<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use Carbon\Carbon;
use Image;

class UploadController extends Controller
{
    public function upload(Request $request)
    {
        $time = Carbon::now();
        $image = $request->file('file');
        $img = Image::make($request->file('file')->getRealPath());
        $exif = $img->exif();
        $extension = $image->getClientOriginalExtension();
        $directory = date_format($time, 'Y');
        // $exif = exif_read_data($image, 'IFD0', 0);
        if (isset($exif["DateTime"])) {
            $date = str_replace(' ', '_', $exif["DateTime"]);
            $date = str_replace(':', '_', $date);
        } else {
            $date = date_format($time, 'Y_m_d_H_i_s');
        }
        $user_name = str_replace(' ', '_', Auth::user()->name);
        $filename = $date."_".$user_name."_".str_random(5).".".$extension;
        $upload_success = $image->storeAs($directory, $filename, 'public');
        if ($upload_success) {
            return response()->json($upload_success, 200);
        } else {
            return response()->json('error', 400);
        }
    }
}
