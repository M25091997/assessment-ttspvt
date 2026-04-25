<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
          Employee {{ isset($employee) ? 'Edit' : 'Add' }}
        </h2>
    </x-slot>



    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
        <div class="bg-white shadow-sm rounded-lg p-6">

            <!-- Form Card -->
            <div class="max-w-md mx-auto bg-white border border-gray-200 rounded-lg shadow-sm">
                <div class="p-6 space-y-5">

                   <form class="space-y-5" 
                        action="{{ isset($employee) ? route('employee.update', $employee->id) : route('employee.store') }}" 
                        method="POST">
                        
                        @csrf

                        @if(isset($employee))
                            @method('PUT')
                        @endif
                                            <!-- Client Name -->
                        <div class="mb-3">
                            <label for="name" class="block mb-1 text-sm font-medium text-gray-700">
                             Name
                            </label>
                            <input type="text" id="name" name="name" value="{{$employee->name ?? ''}}" placeholder="Enter full name" required
                                class="w-full rounded-md border border-gray-300
                                   bg-white px-3 py-2 text-sm text-gray-900
                                   focus:outline-none focus:ring-1
                                   focus:ring-green-400 focus:border-green-400">
                                    @error('name')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="block mb-1 text-sm font-medium text-gray-700">
                                 Email
                            </label>
                            <input type="email" id="email" name="email" value="{{$employee->email ?? ''}}" placeholder="Enter email" required
                                class="w-full rounded-md border border-gray-300
                                   bg-white px-3 py-2 text-sm text-gray-900
                                   focus:outline-none focus:ring-1
                                   focus:ring-green-400 focus:border-green-400">
                            @error('email')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        
                        <!-- Client Phone -->
                        <div class="mb-3">
                            <label for="phone" class="block mb-1 text-sm font-medium text-gray-700">
                             Phone Number
                            </label>
                            <input type="text" id="phone" name="phone" value="{{$employee->phone ?? ''}}" placeholder="Enter phone no" required
                                class="w-full rounded-md border border-gray-300
                                   bg-white px-3 py-2 text-sm text-gray-900
                                   focus:outline-none focus:ring-1
                                   focus:ring-green-400 focus:border-green-400" maxlength="10">
                                    @error('phone')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        @php $depts = ['HR', 'IT', 'Sales', 'Marketing']; @endphp
                       
                            <div class="mb-3">
                                <label for="role" class="block mb-1 text-sm font-medium text-gray-700">
                                    Choose Department
                                </label>

                                <select id="role" name="department" required
                                    class="w-full rounded-md border border-gray-300
                                    bg-white px-3 py-2 text-sm text-gray-900
                                    focus:outline-none focus:ring-1
                                    focus:ring-green-400 focus:border-green-400">

                                    <option value="" disabled selected>Select</option>
                                    @foreach($depts as $dept)                                            
                                        <option value="{{ $dept }}" {{isset($employee) && $employee->department == $dept ? 'selected':''}}>{{ $dept }}</option>
                                    @endforeach  
                                </select>                                  
                                @error('department')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
        

                        <!-- Submit -->
                        <x-primary-button class="mt-3">
                           {{ isset($employee) ? 'Update' : 'Create' }} Employee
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
