<span class="status status-{{ $status }}">{{ \App\Models\Order::STATUSES[$status] ?? $status }}</span>
