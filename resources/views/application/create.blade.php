<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Мои заявки') }}
        </h2>
    </x-slot>

    <div class="py-1">
        <div class="max-w-2xl mx-auto sm:px-2 lg:px-2 space-y-2">
            <div class="p-2 sm:p-4 bg-white shadow sm:rounded-lg">
                    <form method="POST" action="{{ route('application.store') }}">
                        @csrf
                        <select name="course_id" id="course_id">
                            <option value="">Выберети курс</option>
                                @foreach ($courses as $course)
                                    <option value="{{ $course->id }}">{{ $course->name }}</option>
                                @endforeach
                        </select>
                        <div>
                            <label for="start_date">Желаемая дата начала</label>
                            <input type="date" name="start_date" required id="start_date" value="start_date" />
                        </div>
                        <div>
                            <label>Способ оплаты</label>
                            <input type="radio" name="payment_method" value="cash" required>
                            <input type="radio" name="payment_method" value="transfer" required>
                        </div>
                        <button type="submit" >отправить заявку</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</x-app-layout>
