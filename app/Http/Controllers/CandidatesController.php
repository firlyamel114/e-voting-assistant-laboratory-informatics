<?php
 namespace App\Http\Controllers;
 use Illuminate\Http\Request;
 use App\Models\Candidate;
 use App\Models\Voter;

 class CandidatesController extends Controller
 {
    public function index() {
     // Mengambil semua data kandidat dari database
     $candidates = Candidate::all(); 
    
     // Mengirim data ke view 'admin.candidates.index'
    return view('admin.candidates.index', compact('candidates'));
    }
    
    public function create(){
     return view('admin.candidates.create');
    }

    public function store(Request $request){
        // dd($request->all());
        $request->validate([
                'name' => 'required',
                'nim' => 'required|unique:candidates',
                'vision' => 'required',
                'mission' => 'required',
                'photo' => 'image|mimes:jpeg,png,jpg|max:2048'
        ]);

         //handle uplaod poto
         $path = $request->file('photo')->store('candidates', 'public');

         //simpan ke database
        Candidate::create([
            'name' => $request->name,
            'nim' => $request->nim,
            'vision' => $request->vision,
            'mission' => $request->mission,
            'photo' => $path
        ]);

        return redirect()->back()->with('success', 'candidate added successfully!');
    }

     //tampil halaman edit profil kandidat
    public function edit(Candidate $candidate) {
        return view('admin.candidates.edit', compact('candidate'));
    }

    //proses update data
    public function update(Request $request, Candidate $candidate){
        //  dd($request->all(), $request->file('photo'));
        $request->validate([
            'name' => 'required',
            'vision' => 'required',
            'mission' => 'required',
            'photo' => 'image  |mimes:jpeg,png,jpg|max:5120'
        ]);
        
        $data = $request->all();
    //     //jika ingin upload foto baru
    if ($request->hasFile('photo')) {
        $data['photo'] = $request->file('photo')->store('candidates', 'public');
        // Remove the $candidate->photo = $path line entirely
    }

    $candidate->update($data);

    $candidate->update($data);
    return redirect()->route('candidate.index')->with('success', 'Data updated successfully!');
    }


    //hapus data
    public function destroy(Candidate $candidate){
        $candidate->delete();
        return redirect()->back()->with('success', 'Candidate deleted successfully!');
    }


    public function quickCount()
    {
        $candidates = Candidate::withCount('votes')->get();
    //data untuk chart
    $names = $candidates->pluck('name'); 
    $votes = $candidates->pluck('votes_count'); 
    
    $totalVotes = Voter::where('has_voted', 1)->count();
    
    return view('admin.candidates.quick_count', compact('candidates', 'totalVotes', 'names', 'votes'));

    }

    public function reset()
    {
        dd('reset function called');
        \App\Models\Candidate::query()->update(['votes_count' => 0]);

        \App\Models\Voter::query()->update([
             'has_voted' => 0,
             'candidate_id' => null
         ]);

        \DB::table('votes')->delete();
        return redirect()->back()->with('success', 'Semua data voting berhasil di-reset ke nol!');
     }

 } 
