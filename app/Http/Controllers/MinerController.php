<?php
namespace App\Http\Controllers;

use App\Models\Miner;
use Illuminate\Http\Request;

class MinerController extends Controller
{
    /**
     * Display only the logged-in user's miners.
     */
    public function index()
    {
        $miners = auth()->user()
            ->miners()
            ->with('creator')
            ->latest()
            ->paginate(10);

        return view('miners.index', compact('miners'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('miners.create');
    }

    /**
     * Store a new miner for the logged-in user.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'ip_address'  => 'required|ip',
            'pool_url'    => [
                'required',
                'string',
                'max:255',
                'regex:/^stratum\+(tcp|ssl):\/\/.+$/i',
            ],
            'worker_name' => 'required|string|max:255',
            'status'      => 'required|boolean',
        ], [
            'pool_url.regex' => 'Pool URL must start with stratum+tcp:// or stratum+ssl://.',
        ]);

        auth()->user()->miners()->create($validated);

        return redirect()
            ->route('miners.index')
            ->with('success', 'Miner created successfully.');
    }

    /**
     * Display a specific miner belonging to the logged-in user.
     */
    public function show(Miner $miner)
    {
        $miner = $this->getUserMiner($miner);

        $miner->load('creator');

        return view('miners.show', compact('miner'));
    }

    /**
     * Show edit form.
     */
    public function edit(Miner $miner)
    {
        $miner = $this->getUserMiner($miner);

        return view('miners.edit', compact('miner'));
    }

    /**
     * Update an existing miner.
     */
    public function update(Request $request, Miner $miner)
    {
        $miner = $this->getUserMiner($miner);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'ip_address'  => 'required|ip',
            'pool_url'    => [
                'required',
                'string',
                'max:255',
                'regex:/^stratum\+(tcp|ssl):\/\/.+$/i',
            ],
            'worker_name' => 'required|string|max:255',
            'status'      => 'required|boolean',
        ], [
            'pool_url.regex' => 'Pool URL must start with stratum+tcp:// or stratum+ssl://.',
        ]);

        $miner->update($validated);

        return redirect()
            ->route('miners.index')
            ->with('success', 'Miner updated successfully.');
    }

    /**
     * Delete a miner.
     */
    public function destroy(Miner $miner)
    {
        $miner = $this->getUserMiner($miner);

        $miner->delete();

        return redirect()
            ->route('miners.index')
            ->with('success', 'Miner deleted successfully.');
    }

    /**
     * Ensure the miner belongs to the logged-in user.
     */
    private function getUserMiner(Miner $miner): Miner
    {
        return auth()->user()
            ->miners()
            ->findOrFail($miner->id);
    }
}
