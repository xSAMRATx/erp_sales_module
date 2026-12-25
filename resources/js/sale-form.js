const form = document.getElementById('sale-form');

if (form) {
    const products = JSON.parse(form.dataset.products);
    const lines = JSON.parse(form.dataset.lines);
    const tbody = document.getElementById('sale-lines');
    const totalEl = document.getElementById('sale-total');
    const currency = totalEl.textContent.split(' ')[0];

    const money = (value) => `${currency} ${value.toFixed(2)}`;

    function recalculate() {
        let total = 0;
        tbody.querySelectorAll('tr').forEach((row) => {
            const price = Number(row.dataset.price || 0);
            const quantity = Number(row.querySelector('.quantity').value || 0);
            const discount = Number(row.querySelector('.discount').value || 0);
            const amount = price * quantity * (1 - discount / 100);
            row.querySelector('.amount').textContent = money(amount);
            total += amount;
        });
        totalEl.textContent = money(total);
    }

    function addLine(line = {}) {
        const row = document.createElement('tr');
        row.className = 'border-b';

        const select = document.createElement('select');
        select.name = 'product_id[]';
        select.required = true;
        select.className = 'block w-full rounded-md border-gray-300 shadow-sm';
        select.append(new Option('Select product', ''));
        products.forEach((product) => {
            const label = product.sku ? `${product.name} (${product.sku})` : product.name;
            select.append(new Option(label, product.id, false, product.id === line.product_id));
        });

        const price = document.createElement('td');
        const stock = document.createElement('td');
        const quantity = document.createElement('input');
        quantity.type = 'number';
        quantity.min = '1';
        quantity.required = true;
        quantity.value = line.quantity ?? 1;
        quantity.className = 'quantity w-24 rounded-md border-gray-300 shadow-sm';
        const discount = document.createElement('input');
        discount.type = 'number';
        discount.min = '0';
        discount.max = '100';
        discount.step = '0.01';
        discount.value = line.discount ?? 0;
        discount.className = 'discount w-24 rounded-md border-gray-300 shadow-sm';
        const amount = document.createElement('td');
        amount.className = 'amount';
        const remove = document.createElement('button');
        remove.type = 'button';
        remove.textContent = 'Remove';
        remove.className = 'text-red-600';

        function syncProduct() {
            const product = products.find((item) => item.id === Number(select.value));
            row.dataset.price = product?.price ?? 0;
            price.textContent = product ? money(Number(product.price)) : '—';
            stock.textContent = product?.stock ?? '—';
            quantity.name = product ? `quantity[${product.id}]` : '';
            discount.name = product ? `discount[${product.id}]` : '';
            recalculate();
        }

        select.addEventListener('change', syncProduct);
        quantity.addEventListener('input', recalculate);
        discount.addEventListener('input', recalculate);
        remove.addEventListener('click', () => { row.remove(); recalculate(); });

        [select, price, stock, quantity, discount, amount, remove].forEach((el) => {
            const td = document.createElement('td');
            td.className = 'py-2 pr-3';
            td.append(el);
            row.append(td);
        });

        tbody.append(row);
        syncProduct();
    }

    document.getElementById('add-line').addEventListener('click', () => addLine());
    (lines.length ? lines : [{}]).forEach(addLine);
}
