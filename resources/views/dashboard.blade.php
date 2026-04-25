<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        {{-- <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div> --}}

    
         
                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-4">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="flex justify-between items-center mb-3">
                            <h4 class="text-lg font-semibold">Employee</h4>

                            <a href="{{ route('employee.create') }}"
                                class="text-white bg-green-400 hover:bg-green-500
                      focus:ring-4 focus:ring-green-300
                      font-medium rounded text-sm px-4 py-2.5
                      focus:outline-none">
                              + Add New Employee
                            </a>

                        </div>

                        <div
                            class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
                            <table class="w-full text-sm text-left rtl:text-right text-body">
                                <thead
                                    class="text-sm text-body bg-neutral-secondary-soft border-b rounded-base border-default">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 font-medium">
                                            #
                                        </th>
                                        <th scope="col" class="px-6 py-3 font-medium">
                                            Name
                                        </th>
                                        <th scope="col" class="px-6 py-3 font-medium">
                                            Email
                                        </th>
                                        <th scope="col" class="px-6 py-3 font-medium">
                                            Phone
                                        </th>
                                        <th scope="col" class="px-6 py-3 font-medium">
                                            Department
                                        </th>                                      
                                        <th scope="col" class="px-6 py-3 font-medium">
                                            Date
                                        </th>
                                        <th scope="col" class="px-6 py-3 font-medium">
                                            Action
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @forelse (App\Models\Employee::where('role', '!=', 'superadmin')->cursor() as $user)
                                        <tr class="bg-neutral-primary border-b border-default">
                                            <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                                                {{ $loop->iteration }}
                                            </th>
                                            <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                                                {{ $user->name }}
                                            </th>
                                            <td class="px-6 py-4">
                                                {{ $user->email }}
                                            </td>
                                            <td class="px-6 py-4">
                                                 {{ $user->phone }}                                               
                                            </td>
                                            <td class="px-6 py-4">
                                                {{ $user->department }}
                                            </td>
                                            
                                            <td class="px-6 py-4">
                                                {{ $user->created_at->format('d M Y') }}
                                            </td>
                                            <td class="px-6 py-4 ">
    
                                            <!-- Edit -->
                                            <a href="{{ route('employee.edit', $user->id) }}"
                                            class="bg-blue-500 text-white rounded px-3 py-1">
                                                Edit
                                            </a>  &nbsp;

                                            <!-- Delete -->
                                            <form action="{{ route('employee.destroy', $user->id) }}" 
                                                method="POST" 
                                                style="display:inline;">
                                                
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="bg-red-500 text-white rounded px-3 py-1"
                                                    onclick="return confirm('Are you sure you want to delete this employee?')">
                                                   Delete
                                                </button>
                                            </form>

                                        </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                                No records found
                                            </td>
                                        </tr>
                                    @endforelse






                                </tbody>

                            </table>

                        </div>
                        <div class="flex justify-between items-center mb-3 mt-5">
                            <h4 class="text-lg font-semibold"></h4>

                            <div>
                                <a href="{{ route('employee.index') }}"
                                    class="text-white bg-purple-400 hover:bg-purple-500
                      focus:ring-4 focus:ring-purple-300
                      font-medium rounded text-sm px-4 py-2.5
                      focus:outline-none">
                                    View All
                                </a>
                            </div>

                        </div>
                    </div>
                </div>



                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-4">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                        <div class="flex justify-between items-center mb-3">
                            <h4 class="text-lg font-semibold">Leave Manage</h4>
                         
                                    <a href="{{ route('leave.create') }}"
                                        class="text-white bg-green-400 hover:bg-green-500
                      focus:ring-4 focus:ring-green-300
                      font-medium rounded text-sm px-4 py-2.5
                      focus:outline-none">
                                        + Request Leave
                                    </a>
                                
                        </div>

                        <div
                            class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
                            <table class="w-full text-sm text-left rtl:text-right text-body">
                                <thead
                                    class="text-sm text-body bg-neutral-secondary-soft border-b rounded-base border-default">
                                    <tr>
                                        <th scope="col" class="px-6 py-3 font-medium">
                                           #
                                        </th>
                                        <th scope="col" class="px-6 py-3 font-medium">
                                           Request Date
                                        </th>
                                        <th scope="col" class="px-6 py-3 font-medium">
                                            Employee Name
                                        </th>
                                        <th scope="col" class="px-6 py-3 font-medium">
                                             From Date
                                        </th>
                                        <th scope="col" class="px-6 py-3 font-medium">
                                             To Date
                                        </th>
                                        <th scope="col" class="px-6 py-3 font-medium">
                                            Reason
                                        </th>
                                        <th scope="col" class="px-6 py-3 font-medium">
                                            Status
                                        </th>
                                        <th scope="col" class="px-6 py-3 font-medium">
                                            Admin Action
                                        </th>
                                        

                                    </tr>
                                </thead>
                                <tbody>

                                    @forelse (App\Models\Leave::cursor() as $leave)
                                        <tr class="bg-neutral-primary border-b border-default">
                                            <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                                           {{$loop->iteration}}
                                            </th>
                                             <td class="px-6 py-4">
                                                {{ $leave->created_at->format('d M Y') }}
                                            </td>
                                            <td class="px-6 py-4">
                                                {{ $leave->employee->name }}
                                            </td>
                                            <td class="px-6 py-4">
                                                {{ $leave->from_date }} 
                                            </td>
                                            <td class="px-6 py-4">
                                                 {{ $leave->to_date }}
                                            </td>
                                            <td class="px-6 py-4">
                                                {{ $leave->reason }}
                                              
                                            </td>
                                            <td>
                                                @if($leave->status == 'pending')
    <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-xs">Pending</span>
@elseif($leave->status == 'approved')
    <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">Approved</span>
@else
    <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">Rejected</span>
@endif
                                            </td>
                                           <td class="px-6 py-4">
    @if($leave->status == 'pending')

        <!-- Approve -->
        <form action="{{ route('leave.approve', $leave->id) }}" 
              method="POST" style="display:inline;">
            @csrf
            @method('PATCH')
            <button class="bg-green-500 text-white px-3 py-1 rounded">
                Approve
            </button>
        </form>

        <!-- Reject -->
        <form action="{{ route('leave.reject', $leave->id) }}" 
              method="POST" style="display:inline;">
            @csrf
            @method('PATCH')
            <button class="bg-red-500 text-white px-3 py-1 rounded">
                Reject
            </button>
        </form>

    @else
        <span class="text-gray-500">Action Done</span>
    @endif
</td>

                                           
                                        </tr>

                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                                                No records found
                                            </td>
                                        </tr>
                                    @endforelse






                                </tbody>

                            </table>

                        </div>
                        
                    </div>
                </div>
    </div>

              





</x-app-layout>
