<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Msg;
use Illuminate\Support\Facades\DB;

class Chat extends Controller
{
    public function regpage(){
        return view("regbar");
    }

    public function regins(Request $r){
        $n=$r->name;
        $e=$r->email;
        $p=Hash::make($r->pass);
        $fl=$r->file("uimg");
        if(isset($fl)){
            $fn=time().$fl->getClientOriginalName();
            $fl->move("user_img",$fn);
        }
         
        $obj=new User();
        $obj->name=$n;
        $obj->email=$e;
        $obj->password=$p;
        $obj->uimg=$fn;
        $obj->save();

        return redirect(route("loginpage"));

    }

    public function loginpage(){
        return view("loginbar");
    }

    public function loginins(Request $r){
        $e=$r->email;
        $p=$r->pass;

        if(Auth::attempt(["email"=>$e, "password"=>$p])){
            // echo "success";
            return redirect("chatpage");
        }else{
            return redirect(route("loginpage"))->with("msg", "Invalid Login");
        }

    }

    public function chatpage(){

        $uid=Auth::user()->id;
        $obj=User::where("id","!=",$uid)->get();
        return view("chatbar"
        )->with(["value"=>$obj]);
    }

    public function detailspage(Request $r){

        $id=$r->cid;
        $obj=User::find($id);
        $uid=Auth::user()->id;
        $obj2=User::where("id","!=",$uid)->get();
        $obj3=DB::select("SELECT * FROM chat WHERE (rcv_id = '$id' AND snd_id = '$uid') OR (rcv_id = '$uid' AND snd_id = '$id')");
 
       

        return view("chatdetails")->with(["value"=>$obj, "abc"=>$obj2, "rcvid"=>$id, "obj3"=>$obj3]);
    } 

    public function msgins(Request $r){

        $sndid=$r->sndid;
        $rcvid=$r->rcvid;
        $msg=$r->message;

        $obj=new Msg();
        $obj->msg=$msg;
        $obj->snd_id=$sndid;
        $obj->rcv_id=$rcvid;
        $obj->save();

        return redirect(url("chatdetails")."/".$rcvid);

    }


}
