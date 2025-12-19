<x-app-layout>
    <x-slot name="header">
        <div style="display:flex;align-items:center;justify-content:space-between;">
            <h2 style="font-weight:800;font-size:18px;">
                Nueva comanda
            </h2>

            <a href="{{ route('orders.index') }}"
               style="font-size:13px;text-decoration:underline;color:#111827;">
                Volver
            </a>
        </div>
    </x-slot>

    <div style="padding:24px 0;">
        <div style="max-width:1000px;margin:0 auto;padding:0 16px;">
            <div style="background:#fff;border:1px solid #e5e7eb;border-radius:12px;overflow:hidden;">
                <div style="padding:18px;">

                    {{-- Errores --}}
                    @if ($errors->any())
                        <div style="margin-bottom:14px;background:#fef2f2;border:1px solid #fecaca;color:#991b1b;padding:12px;border-radius:10px;">
                            <div style="font-weight:800;margin-bottom:6px;">Errores:</div>
                            <ul style="margin:0;padding-left:18px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('orders.store') }}" id="orderForm">
                        @csrf

                        {{-- Datos de la comanda --}}
                        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:14px;">
                            <div>
                                <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px;color:#374151;">
                                    Cliente / Mesa (opcional)
                                </label>
                                <input type="text"
                                       name="customer_name"
                                       value="{{ old('customer_name') }}"
                                       placeholder="Ej: Mesa 4 / Juan / Delivery..."
                                       style="width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:10px;">
                            </div>

                            <div>
                                <label style="display:block;font-size:13px;font-weight:700;margin-bottom:6px;color:#374151;">
                                    Nota (opcional)
                                </label>
                                <input type="text"
                                       name="notes"
                                       value="{{ old('notes') }}"
                                       placeholder="Ej: sin cebolla, extra salsa..."
                                       style="width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:10px;">
                            </div>
                        </div>

                        {{-- Encabezado productos + botón --}}
                        <div style="display:flex;align-items:center;justify-content:space-between;margin:14px 0 10px;">
                            <div>
                                <div style="font-weight:800;color:#111827;">Productos</div>
                                <div style="font-size:12px;color:#6b7280;">Agrega varias filas con el botón</div>
                            </div>

                            {{-- BOTÓN VISIBLE SÍ O SÍ (con estilos inline) --}}
                            <button type="button" id="addRowBtn"
                                    style="background:#4f46e5;color:white;padding:10px 14px;border-radius:10px;
                                           font-weight:800;font-size:13px;border:none;cursor:pointer;">
                                + Agregar producto
                            </button>
                        </div>

                        {{-- Tabla productos --}}
                        <div style="border:1px solid #e5e7eb;border-radius:12px;overflow:auto;">
                            <table style="width:100%;border-collapse:collapse;min-width:680px;">
                                <thead style="background:#f9fafb;border-bottom:1px solid #e5e7eb;">
                                    <tr>
                                        <th style="text-align:left;padding:10px;font-size:13px;">Producto</th>
                                        <th style="text-align:right;padding:10px;font-size:13px;">Precio</th>
                                        <th style="text-align:center;padding:10px;font-size:13px;">Cantidad</th>
                                        <th style="text-align:right;padding:10px;font-size:13px;">Subtotal</th>
                                        <th style="text-align:right;padding:10px;font-size:13px;">Acción</th>
                                    </tr>
                                </thead>

                                <tbody id="itemsTbody">
                                    @php
                                        $oldItems = old('items', []);
                                        if (count($oldItems) === 0) {
                                            $oldItems = [['product_id' => '', 'quantity' => 1]];
                                        }
                                    @endphp

                                    @foreach ($oldItems as $i => $row)
                                        <tr class="item-row" data-index="{{ $i }}" style="border-bottom:1px solid #e5e7eb;">
                                            <td style="padding:10px;">
                                                <select name="items[{{ $i }}][product_id]"
                                                        class="product-select"
                                                        style="width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:10px;">
                                                    <option value="">-- Selecciona --</option>
                                                    @foreach ($products as $product)
                                                        <option value="{{ $product->id }}"
                                                                data-price="{{ (int)$product->price }}"
                                                                {{ (string)($row['product_id'] ?? '') === (string)$product->id ? 'selected' : '' }}>
                                                            {{ $product->name }} — ${{ number_format($product->price, 0, ',', '.') }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>

                                            <td style="padding:10px;text-align:right;">
                                                <span class="unit-price">$0</span>
                                            </td>

                                            <td style="padding:10px;text-align:center;">
                                                <input type="number"
                                                       name="items[{{ $i }}][quantity]"
                                                       class="qty-input"
                                                       min="1"
                                                       value="{{ (int)($row['quantity'] ?? 1) }}"
                                                       style="width:90px;text-align:center;padding:10px 10px;border:1px solid #d1d5db;border-radius:10px;">
                                            </td>

                                            <td style="padding:10px;text-align:right;font-weight:800;">
                                                <span class="line-total">$0</span>
                                            </td>

                                            <td style="padding:10px;text-align:right;">
                                                <button type="button" class="remove-row"
                                                        style="background:transparent;border:none;color:#dc2626;
                                                               font-weight:800;font-size:12px;cursor:pointer;text-decoration:underline;">
                                                    Quitar
                                                </button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Total --}}
                        <div style="display:flex;justify-content:flex-end;align-items:center;gap:16px;margin-top:12px;">
                            <div style="text-align:right;">
                                <div style="font-size:12px;color:#6b7280;">Total</div>
                                <div id="grandTotal" style="font-size:26px;font-weight:900;color:#111827;">$0</div>
                            </div>
                        </div>

                        {{-- Guardar --}}
                        <div style="display:flex;justify-content:flex-end;margin-top:16px;">
                            <button type="submit"
                                    style="background:#059669;color:white;padding:10px 14px;border-radius:10px;
                                           font-weight:900;font-size:13px;border:none;cursor:pointer;">
                                Guardar comanda
                            </button>
                        </div>
                    </form>

                    {{-- Template fila --}}
                    <template id="rowTemplate">
                        <tr class="item-row" data-index="__i__" style="border-bottom:1px solid #e5e7eb;">
                            <td style="padding:10px;">
                                <select name="items[__i__][product_id]"
                                        class="product-select"
                                        style="width:100%;padding:10px 12px;border:1px solid #d1d5db;border-radius:10px;">
                                    <option value="">-- Selecciona --</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}" data-price="{{ (int)$product->price }}">
                                            {{ $product->name }} — ${{ number_format($product->price, 0, ',', '.') }}
                                        </option>
                                    @endforeach
                                </select>
                            </td>

                            <td style="padding:10px;text-align:right;">
                                <span class="unit-price">$0</span>
                            </td>

                            <td style="padding:10px;text-align:center;">
                                <input type="number"
                                       name="items[__i__][quantity]"
                                       class="qty-input"
                                       min="1"
                                       value="1"
                                       style="width:90px;text-align:center;padding:10px 10px;border:1px solid #d1d5db;border-radius:10px;">
                            </td>

                            <td style="padding:10px;text-align:right;font-weight:800;">
                                <span class="line-total">$0</span>
                            </td>

                            <td style="padding:10px;text-align:right;">
                                <button type="button" class="remove-row"
                                        style="background:transparent;border:none;color:#dc2626;
                                               font-weight:800;font-size:12px;cursor:pointer;text-decoration:underline;">
                                    Quitar
                                </button>
                            </td>
                        </tr>
                    </template>

                    <script>
                        const tbody = document.getElementById('itemsTbody');
                        const addRowBtn = document.getElementById('addRowBtn');
                        const rowTemplate = document.getElementById('rowTemplate');
                        const grandTotalEl = document.getElementById('grandTotal');

                        function clp(n) {
                            n = Math.max(0, parseInt(n || 0, 10));
                            return '$' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                        }

                        function nextIndex() {
                            let max = -1;
                            tbody.querySelectorAll('tr.item-row').forEach(tr => {
                                const i = parseInt(tr.dataset.index || '-1', 10);
                                if (!Number.isNaN(i)) max = Math.max(max, i);
                            });
                            return max + 1;
                        }

                        function recalc() {
                            let total = 0;
                            tbody.querySelectorAll('tr.item-row').forEach(tr => {
                                const select = tr.querySelector('.product-select');
                                const qtyInput = tr.querySelector('.qty-input');

                                const opt = select.options[select.selectedIndex];
                                const price = opt ? parseInt(opt.getAttribute('data-price') || '0', 10) : 0;
                                const qty = Math.max(1, parseInt(qtyInput.value || '1', 10));
                                qtyInput.value = qty;

                                tr.querySelector('.unit-price').textContent = clp(price);
                                const line = select.value ? (price * qty) : 0;
                                tr.querySelector('.line-total').textContent = clp(line);

                                total += line;
                            });

                            grandTotalEl.textContent = clp(total);
                        }

                        addRowBtn.addEventListener('click', () => {
                            const i = nextIndex();
                            const html = rowTemplate.innerHTML.replaceAll('__i__', String(i));
                            tbody.insertAdjacentHTML('beforeend', html);
                            recalc();
                        });

                        tbody.addEventListener('click', (e) => {
                            const btn = e.target.closest('.remove-row');
                            if (!btn) return;
                            const tr = btn.closest('tr');
                            if (!tr) return;
                            tr.remove();

                            if (tbody.querySelectorAll('tr.item-row').length === 0) {
                                addRowBtn.click();
                            }
                            recalc();
                        });

                        tbody.addEventListener('change', (e) => {
                            if (e.target.matches('.product-select') || e.target.matches('.qty-input')) recalc();
                        });
                        tbody.addEventListener('input', (e) => {
                            if (e.target.matches('.qty-input')) recalc();
                        });

                        document.getElementById('orderForm').addEventListener('submit', (e) => {
                            const ok = Array.from(tbody.querySelectorAll('tr.item-row')).some(tr => {
                                const sel = tr.querySelector('.product-select');
                                return sel && sel.value;
                            });
                            if (!ok) {
                                e.preventDefault();
                                alert('Debes seleccionar al menos 1 producto.');
                            }
                        });

                        recalc();
                    </script>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
