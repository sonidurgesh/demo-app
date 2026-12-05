<?php
namespace App\Http\Controllers;

use App\Models\Miner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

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
        // Validate form request
        $validated = $request->validate($this->rules(), $this->messages());

        try {
            DB::beginTransaction();

            auth()->user()->miners()->create($validated);

            DB::commit();

            return redirect()
                ->route('miners.index')
                ->with('success', 'Miner created successfully.');
        } catch (\Throwable $ex) {
            DB::rollBack();
            Log::error('Failed to create miner.', ['exception' => $ex]);

            return back()
                ->withInput()
                ->with('error', 'Failed to create miner. Please try again.');
        }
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

        $validated = $request->validate($this->rules(), $this->messages());

        try {
            DB::beginTransaction();

            $miner->update($validated);

            DB::commit();

            return redirect()
                ->route('miners.index')
                ->with('success', 'Miner updated successfully.');
        } catch (\Throwable $ex) {
            DB::rollBack();
            Log::error('Failed to update miner.', ['miner_id' => $miner->id, 'exception' => $ex]);

            return back()
                ->withInput()
                ->with('error', 'Failed to update miner. Please try again.');
        }
    }

    /**
     * Delete a miner.
     */
    public function destroy(Miner $miner)
    {
        $miner = $this->getUserMiner($miner);

        try {
            DB::beginTransaction();

            $miner->delete();

            DB::commit();

            return redirect()
                ->route('miners.index')
                ->with('success', 'Miner deleted successfully.');
        } catch (\Throwable $ex) {
            DB::rollBack();
            Log::error('Failed to delete miner.', ['miner_id' => $miner->id, 'exception' => $ex]);

            return redirect()
                ->route('miners.index')
                ->with('error', 'Failed to delete miner. Please try again.');
        }
    }

    /**
     * Validation rules shared by store and update.
     */
    private function rules(): array
    {
        return [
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
        ];
    }

    /**
     * Custom validation messages shared by store and update.
     */
    private function messages(): array
    {
        return [
            'pool_url.regex' => 'Pool URL must start with stratum+tcp:// or stratum+ssl://.',
        ];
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
