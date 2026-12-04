<?php

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;

use App\Models\Status;
use App\Models\RoomType;
use App\Models\PaymentMethod;
use App\Models\Application;

new class extends Component {
    use WithPagination;

    #[Url]
    public string $search = '';
    #[Url]
    public string $status = '';
    #[Url]
    public string $room_type = '';
    #[Url]
    public string $payment = '';
    #[Url]
    public string $sort = 'date_desc';

    public $status_history;

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        $query = Application::query()->withTrashed();

        if ($this->search !== '') {
            $query->where('event', 'like', "%{$this->search}%");
        }
        if ($this->status !== '') {
            $query->where('status_id', $this->status);
        }
        if ($this->room_type !== '') {
            $query->where('room_type_id', $this->room_type);
        }
        if ($this->payment !== '') {
            $query->where('payment_method_id', $this->payment);
        }
        if ($this->sort === 'date_asc') {
            $query->orderBy('event_date');
        } else {
            $query->orderBy('event_date', 'desc');
        }

        $apps = $query->paginate(8);

        $statuses = Status::pluck('name', 'id')->all();
        $statuses_all = Status::all();
        $roomTypes = RoomType::all();
        $pms = PaymentMethod::all();

        $count = Application::withTrashed()->count();

        return $this->view([
            'applications' => $apps,
            'statuses' => $statuses,
            'statuses_all' => $statuses_all,
            'roomTypes' => $roomTypes,
            'paymentMethods' => $pms,
            'appsCount' => $count
        ]);
    }

    public function clearFilters()
    {
        $this->reset('search', 'status', 'room_type', 'payment', 'sort');
        $this->resetPage();
    }

    public function updated($property)
    {
        if (in_array($property, get_object_vars($this))) {
            $this->resetPage();
        }
    }
};
?>

<div>
    <p class="fs-5"><b>Всего заявок: </b>{{ $appsCount }}</p>

    <form action="/admin" method="get" class="d-flex flex-column gap-3 col-10 mt-4">
        @csrf
        <div class="d-flex justify-content-between row">
            <div class="col-3">
                <label for="search" class="form-label">Название конференции</label>
                <input type="text" class="form-control" name="search" id="search" wire:model.live="search" wire:model.live.debounce.500ms>
            </div>

            <div class="col-3">
                <label for="status" class="form-label">Статус обработки</label>
                <select class="form-select" wire:model.live="status" aria-label="Default select example" name="status" id="status">
                    <option value="">Все статусы</option>
                    @foreach ($statuses_all as $status)
                    <option value="{{ $status->id }}">{{ $status->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-3">
                <label for="room_type" class="form-label">Тип помещения</label>
                <select class="form-select" aria-label="Default select example" name="room_type" id="room_type" wire:model.live="room_type">
                    <option value="">Все типы</option>
                    @foreach ($roomTypes as $room)
                    <option value="{{ $room->id }}">{{ $room->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-3">
                <label for="payment" class="form-label">Способ оплаты</label>
                <select class="form-select" aria-label="Default select example" name="payment" id="payment" wire:model.live="payment">
                    <option value="">Все способы</option>
                    @foreach ($paymentMethods as $pay)
                    <option value="{{ $pay->id }}">{{ $pay->name }}</option>
                    @endforeach
                </select>
            </div>

        </div>

        <div class="d-flex align-items-end row">
            <div class="col-3">
                <label for="sort" class="form-label">Сортировка по дате</label>
                <select wire:model.live="sort" class="form-select" aria-label="Default select example" name="sort" id="sort">
                    <option value="date_desc">Сначала новые</option>
                    <option value="date_asc">Сначала старые</option>
                </select>
            </div>

            <div class="d-flex col-3 gap-2">
                <button type="button" class="btn btn-outline-danger" wire:click="clearFilters">Сбросить</button>
            </div>
        </div>
    </form>

    <div class="admin_list d-flex mt-4 flex-wrap gap-4 justify-content-center justify-content-lg-start">

        @foreach ($applications as $app)
        <div class="d-flex flex-column justify-content-between admin_app_card">
            <div>
                <span class="spec_text">Заявка №{{ $loop->iteration }}</span>
                <p><b>ID заявки:</b> {{ $app->id }}</p>
                <p><b>Название:</b> {{ $app->event }}</p>
            </div>

            <div>
                <p><b>Дата:</b> {{ $app->event_date }}</p>
                <p><b>Статус:</b> {{ $app->status->name }}</p>
                <p><b>Помещение:</b> {{ $app->roomType->name }}</p>
                <p><b>Оплата:</b> {{ $app->paymentMethod->name }}</p>

                <x-bf::form url="/applications/{{ $app->id }}" method="patch" class="d-flex flex-column gap-3 mt-3 mb-2">
                    <x-bf::select name="status" label="Изменить статус: " :choices="$statuses" :selected="$app->status_id" />
                    <x-bf::submit class="btn main_btn">Изменить</x-bf::submit>
                </x-bf::form>


                <!-- ВОССТАНОВЛЕНИЕ ЗАЯВКИ -->
                @if ($app->status->name == 'Отменена пользователем')
                <div class="d-flex flex-column">
                    <x-bf::form url="/applications/{{ $app->id }}/restore" method="patch" class="d-flex flex-column mb-0">
                        <x-bf::submit class="btn yellow_btn">Восстановить</x-bf::submit>
                    </x-bf::form>
                </div>
                @endif

                <!-- ОТКЛОНЕНИЕ ЗАЯВКИ -->
                @if ($app->status->name == 'Новая')
                <div class="d-flex flex-column">
                    <button type="button" class="btn danger_btn" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $app->id }}">Отклонить</button>
                </div>

                @push('modalReject')
                <div class="modal fade" id="rejectModal{{ $app->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Отклонение заявки</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <x-bf::form url="/applications/{{ $app->id }}/reject" method="patch" class="d-flex flex-column">
                                    <x-bf::textarea name="reject_reason" label="Укажите причину отклонения" rows="2" />

                                    <div class="align-self-end">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                                        <x-bf::submit class="btn danger_btn">Подтвердить</x-bf::submit>
                                    </div>
                                </x-bf::form>
                            </div>
                        </div>
                    </div>
                </div>
                @endpush
                @endif

                <!-- ИСТОРИЯ СТАТУСОВ -->
                <p class="text-center mt-3 status_link" data-bs-toggle="modal" data-bs-target="#exampleModal{{ $app->id }}">История изменения статуса</p>

                @push('modals')
                <div class="modal fade" id="exampleModal{{ $app->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">История изменения статуса заявки</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th scope="col">ID записи</th>
                                            <th scope="col">Статус</th>
                                            <th scope="col">Когда изменен</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($status_history as $rec)
                                        @if ($rec->application_id == $app->id)
                                        <tr>
                                            <th scope="row">{{ $rec->id }}</th>
                                            <td>{{ $rec->status->name }}</td>
                                            <td>{{ $rec->created_at }}</td>
                                        </tr>
                                        @endif
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
                            </div>
                        </div>
                    </div>
                </div>
                @endpush

            </div>
        </div>
        @endforeach
    </div>
    <div class="pagination_links mt-5">
        {{ $applications->links() }}
    </div>
</div>