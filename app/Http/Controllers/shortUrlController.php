<?php

namespace App\Http\Controllers;
    use App\Models\shortUrlModel;

    use Illuminate\Http\Request;
    use Illuminate\Support\Str;

    class shortUrlController extends Controller
    {
        public function store(Request $request){

        $request->validate([
            'url'=>'required|url'
        ],
        [
                'url.required' => 'URL field is required.',
                'url.url' => 'Please enter a valid URL.'
        ]

        );

        $shortCode = Str::random(6);
        $create = shortUrlModel :: create ([

        'original_url'=>$request->url,
        'short_code' => $shortCode
        ]);

        return response()->json([   
            'status'=> 1,
            'message'=>"stored",
            "data"=>$create,
            ]);


        }
        public function redirect($code){

        $checkExistv = shortUrlModel::where('short_code',$code)->first();
        if(!$checkExistv){
return response()->json(   [            
                'status' => 0,
                'message' => 'Short URL not found'
            ], 404);

        }

                $checkExistv->increment('clicks');

            return response()->json(
                [
                    'status' => 1,
                    "data" => $checkExistv->original_url,
                    "message" => "success"
                ]
            );

        
    }
    }
