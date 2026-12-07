<?php

namespace Modules\Transaction\Livewire;

use App\Support\JalaliDate;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Modules\User\Enum\UserMetaEnum;
use Modules\Transaction\app\Models\Transaction;
use Modules\Transaction\Enum\TransactionStatusEnum;

class TransactionLivewire extends Component
{
    use WithPagination;

    #[Url]
    public array $search = [];
    public array $fetchData = [];
    public function startSearch()
    {
        $this->resetPage();
    }
    public function resetProperties() {
        $this->search = [] ;
        $this->resetPage();
    }
    public function render()
    {
        $query = Transaction::query()->with('user');
        $date = Transaction::paymentDateSql($query->getModel()->getConnection());
        $from = $this->search['from'] ?? null;
        $to = $this->search['to'] ?? null;
        $dateError = JalaliDate::rangeError($from, $to);
        $query->select('transactions.*')->selectRaw("{$date} as listing_date");
        if ($dateError) {
            $query->whereRaw('1 = 0');
        } else {
            if ($start = JalaliDate::toGregorian($from)) {
                $query->whereRaw("{$date} >= ?", [$start]);
            }
            if ($end = JalaliDate::toGregorian($to)) {
                $query->whereRaw("{$date} < ?", [\Carbon\CarbonImmutable::parse($end)->addDay()->toDateString()]);
            }
        }
        $searchCriteria = [
            'remove_0_transaction' => [
                'condition' => true,
                'callback' => function ($query) {
                    return $query->where('cost','!=' , 0);
                },
            ],
            'idSearch' => [
                'condition' => isset($this->search['id']),
                'callback' => function ($query) {
                    return $query->whereId($this->search['id']);
                },
            ],
            'search.transaction.status' => [
                'condition' => isset($this->search['transaction']['status']),
                'callback' => function ($query) {
                    $value = $this->search['transaction']['status'];
                    $status = is_numeric($value) ? TransactionStatusEnum::tryFrom((int) $value) : null;

                    return $status && $status !== TransactionStatusEnum::ALL ? $query->where('status', $status->value) : $query;
                },
            ],
            'search-user-id' => [
                'condition' => isset($this->search['user']['id']),
                'callback' => function ($query) {
                    $query->whereHas('user', function ($qq) {
                        return $qq->where('id', $this->search['user']['id']);
                    });
                },
            ],
            'search-user-name' => [
                'condition' => isset($this->search['user']['name']),
                'callback' => function ($query) {
                    return $query->whereHas('user', function ($qq) {
                        return $qq->whereHas('metas', function ($qqq) {
                            $qqq->where(function ($qqqq) {
                                return $qqqq->where('meta_key', UserMetaEnum::FIRST_NAME)
                                    ->where('meta_value', 'LIKE', "%{$this->search['user']['name']}%");
                            })->orwhere(function ($qqqq) {
                                return $qqqq->where('meta_key', UserMetaEnum::LAST_NAME)
                                    ->where('meta_value', 'LIKE', "%{$this->search['user']['name']}%");
                            });
                        });
                    });
                },
            ],
            'search-user-mobile' => [
                'condition' => isset($this->search['user']['mobile']),
                'callback' => function ($query) {
                    return $query->whereHas('user', function ($qq) {
                        return $qq->where('mobile', 'LIKE', "%{$this->search['user']['mobile']}%");
                    });
                },
            ],
            'search-user-nationalCode' => [
                'condition' => isset($this->search['user']['nationalCode']),
                'callback' => function ($query) {
                    return $query->whereHas('user', function ($qq) {
                        return $qq->whereHas('metas', function ($qqq) {
                            $qqq->where('meta_key', UserMetaEnum::NATIONAL_CODE)->where('meta_value', 'LIKE', "%{$this->search['user']['nationalCode']}%");
                        });
                    });
                },
            ],
            'search-appId' => [
                'condition' => isset($this->search['appId']),
                'callback' => function ($query) {
                    return $query->where('transactionable_id', 'LIKE', "%{$this->search['appId']}%");
                },
            ],
        ];

        foreach ($searchCriteria as $property => $config) {
            $condition = $config['condition'];
            $callback = $config['callback'];
            if ($condition) {
                $query->when($condition, $callback);
            }
        }
        return view(
            'transaction::livewire.transaction-livewire',

            ['transactions' => $query->orderByDesc('listing_date')->orderByDesc('id')->paginate(10), 'dateError' => $dateError]
        );
    }
}
