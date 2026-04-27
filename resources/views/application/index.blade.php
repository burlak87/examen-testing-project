<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Мои заявки') }}
        </h2>
    </x-slot>



    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                @forelse ($applications as $application)
                    <h5 class="text-gray-800"> {{ $application->course->name }}</h5>
                    <h6 class="text-gray-800">{{ $application->start_date }} </h6>
                    <p class="text-gray-800">{{ $application->course->description }} </p>
                    <p class="text-gray-800">{{ $application->payment_method }} </p>
                @empty
                    <p class="text-gray-500">У вас пока нет заявок</p>
                @endforelse
            </div>
        </div>
    </div>

</x-app-layout>
