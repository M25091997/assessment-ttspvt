<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
             Leave {{ isset($leave) ? 'Edit' : 'Add' }}
        </h2>
    </x-slot>



    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
        <div class="bg-white shadow-sm rounded-lg p-6">

            <div class="max-w-md mx-auto bg-white border border-gray-200 rounded-lg shadow-sm">
                <div class="p-6 space-y-5">

                    <form class="space-y-5" 
                        action="{{ isset($leave) ? route('leave.update', $leave->id) : route('leave.store') }}" 
                        method="POST">
                        
                        @csrf
                        @if(isset($leave))
                            @method('PUT')
                        @endif

                        <!-- Employee Select -->
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-700">
                                Select Employee
                            </label>
                            <select name="employee_id" required
                                class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                                
                                <option value="">-- Select Employee --</option>
                                @foreach($employees as $emp)
                                    <option value="{{ $emp->id }}"
                                        {{ isset($leave) && $leave->employee_id == $emp->id ? 'selected' : '' }}>
                                        {{ $emp->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('employee_id')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- From Date -->
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-700">
                                From Date
                            </label>
                            <input type="date" name="from_date" required
                                value="{{ $leave->from_date ?? '' }}"
                                class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                            @error('from_date')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- To Date -->
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-700">
                                To Date
                            </label>
                            <input type="date" name="to_date" required
                                value="{{ $leave->to_date ?? '' }}"
                                class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">
                            @error('to_date')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Reason -->
                        <div>
                            <label class="block mb-1 text-sm font-medium text-gray-700">
                                Reason
                            </label>
                            <textarea name="reason" rows="3" required
                                class="w-full rounded-md border border-gray-300 px-3 py-2 text-sm">{{ $leave->reason ?? '' }}</textarea>
                            @error('reason')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit -->
                        <x-primary-button class="mt-3">
                            {{ isset($leave) ? 'Update' : 'Apply' }} Leave
                        </x-primary-button>

                       <a href="{{ route('dashboard') }}" 
                       class="inline-block bg-red-500 text-white px-4 py-2 rounded">
                        Cancel
                    </a>

                    </form>

                </div>
            </div>

        </div>
    </div>


</x-app-layout>
