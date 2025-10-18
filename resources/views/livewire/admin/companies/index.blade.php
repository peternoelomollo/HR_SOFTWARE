<div>
    {{-- In work, do what you enjoy. --}}
        <div class="relative mb-6 w-full">
        <flux:heading size="xl">
            Companies
        </flux:heading>
        <flux:subheading size="lg" class="mb-6">
           List of companies
        </flux:subheading>
        <flux:separator/>
    </div>
    <div class="flex flex-col bg-nos-200">
        <div class="overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 sm:px-6 lg:px-8">
                <div class="overflow-hidden">
                    <table class="min-w-full text-left text-sm font-light">
                        <thead class="border-b font-medium dark:border-neutral-500">
                        <tr>
                            <th scope="col" class="px-6 py-4">#</th>
                            <th scope="col" class="px-6 py-4">Name</th>
                            <th scope="col" class="px-6 py-4">Email</th>
                            <th scope="col" class="px-6 py-4">Website</th>
                            <th scope="col" class="px-6 py-4">Logo</th>
                            <th scope="col" class="px-6 py-4">Action</th>
                        </tr>
                        </thead>




                        <tbody>
                        @foreach(auth()->user()->$companies as $company)
                            <tr class ='text-center bg-nos-100 hover:bg-nos-50'>
                                <td>{{$company->id}}
                                    
                                </td>
                                <td>{{$company}}</td>
                                <td></td>
                                <td></td>
                            </tr>
                        @endforeach



                        </tbody>

                    </table>
                </div>
            </div>
                            
                        
        </div>
    </div>
</div>
