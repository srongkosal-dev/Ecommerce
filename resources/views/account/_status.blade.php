<span class="status-pill status-{{ $status }}">{{ \App\Models\Order::STATUSES[$status] ?? $status }}</span>
