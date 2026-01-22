<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yummy Toast - Rekapan Stock</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #fff5e6 0%, #ffe6cc 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .header h1 {
            color: #ff6b35;
            font-size: 2.5em;
            margin-bottom: 5px;
        }
        
        .header p {
            color: #666;
        }
        
        .summary {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        
        .summary-card {
            padding: 20px;
            border-radius: 15px;
            color: white;
            text-align: center;
        }
        
        .summary-card.blue { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .summary-card.green { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
        .summary-card.red { background: linear-gradient(135deg, #eb3349 0%, #f45c43 100%); }
        
        .summary-card h3 {
            font-size: 2.5em;
            margin: 10px 0;
        }
        
        .stock-grid {
            display: grid;
            gap: 15px;
        }
        
        .stock-item {
            background: white;
            border-radius: 15px;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        
        .stock-item:hover {
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            transform: translateY(-2px);
        }
        
        .stock-item.aman { border-left: 5px solid #38ef7d; }
        .stock-item.rendah { border-left: 5px solid #ffd700; background: #fffbeb; }
        .stock-item.habis { border-left: 5px solid #f45c43; background: #fee; }
        
        .stock-info h3 {
            font-size: 1.3em;
            margin-bottom: 5px;
            color: #333;
        }
        
        .stock-quantity {
            font-size: 1.8em;
            font-weight: bold;
            color: #ff6b35;
        }
        
        .stock-unit {
            color: #666;
            font-size: 0.9em;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 0.75em;
            font-weight: bold;
            margin-left: 10px;
        }
        
        .badge.habis {
            background: #fee;
            color: #f45c43;
        }
        
        .badge.rendah {
            background: #fffbeb;
            color: #ffd700;
        }
        
        .stock-controls {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .btn {
            width: 40px;
            height: 40px;
            border: none;
            border-radius: 10px;
            font-size: 1.5em;
            cursor: pointer;
            transition: all 0.2s;
            color: white;
            font-weight: bold;
        }
        
        .btn:hover {
            transform: scale(1.1);
        }
        
        .btn-minus {
            background: #f45c43;
        }
        
        .btn-plus {
            background: #38ef7d;
        }
        
        .stock-input {
            width: 70px;
            text-align: center;
            font-size: 1.2em;
            font-weight: bold;
            padding: 8px;
            border: 2px solid #ddd;
            border-radius: 8px;
        }
        
        .history {
            background: white;
            border-radius: 15px;
            padding: 20px;
            margin-top: 30px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            max-height: 400px;
            overflow-y: auto;
        }
        
        .history h3 {
            margin-bottom: 15px;
            color: #333;
        }
        
        .history-item {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 10px;
            font-size: 0.9em;
        }
        
        .history-item strong {
            color: #ff6b35;
        }
        
        .history-item .change {
            color: #38ef7d;
            font-weight: bold;
        }
        
        .history-item .change.minus {
            color: #f45c43;
        }
        
        .history-item .time {
            color: #999;
            font-size: 0.85em;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🍞 Yummy Toast</h1>
            <p>Sistem Rekapan Stock Barang</p>
            
            <div class="summary">
                <div class="summary-card blue">
                    <p>Total Item</p>
                    <h3 id="totalItems">0</h3>
                </div>
                <div class="summary-card green">
                    <p>Stock Aman</p>
                    <h3 id="stockAman">0</h3>
                </div>
                <div class="summary-card red">
                    <p>Perlu Restock</p>
                    <h3 id="needRestock">0</h3>
                </div>
            </div>
        </div>
        
        <div class="stock-grid" id="stockList"></div>
        
        <div class="history">
            <h3>📝 Riwayat Perubahan</h3>
            <div id="historyList">
                <p style="text-align: center; color: #999;">Belum ada perubahan</p>
            </div>
        </div>
    </div>

    <script>
        let stocks = [
            { id: 1, name: 'Roti', quantity: 0, unit: 'pcs', minStock: 50 },
            { id: 2, name: 'Telur', quantity: 0, unit: 'butir', minStock: 30 },
            { id: 3, name: 'Daging (Ayam)', quantity: 0, unit: 'kg', minStock: 5 },
            { id: 4, name: 'Daging (Sapi)', quantity: 0, unit: 'kg', minStock: 3 },
            { id: 5, name: 'Kulit Kebab', quantity: 0, unit: 'pcs', minStock: 20 },
            { id: 6, name: 'Keju', quantity: 0, unit: 'kg', minStock: 2 },
            { id: 7, name: 'Sosis', quantity: 0, unit: 'pcs', minStock: 30 },
            { id: 8, name: 'Kemasan (Toast)', quantity: 0, unit: 'pcs', minStock: 50 },
            { id: 9, name: 'Kemasan (Hot Dog)', quantity: 0, unit: 'pcs', minStock: 50 }
        ];
        
        let history = [];
        
        function getStatus(item) {
            if (item.quantity === 0) return 'habis';
            if (item.quantity <= item.minStock) return 'rendah';
            return 'aman';
        }
        
        function updateSummary() {
            const total = stocks.reduce((sum, item) => sum + item.quantity, 0);
            const aman = stocks.filter(item => getStatus(item) === 'aman').length;
            const needRestock = stocks.filter(item => {
                const s = getStatus(item);
                return s === 'habis' || s === 'rendah';
            }).length;
            
            document.getElementById('totalItems').textContent = total;
            document.getElementById('stockAman').textContent = aman;
            document.getElementById('needRestock').textContent = needRestock;
        }
        
        function addHistory(itemName, change, newQty) {
            const now = new Date();
            const time = now.toLocaleString('id-ID');
            
            history.unshift({
                itemName,
                change,
                newQty,
                time
            });
            
            if (history.length > 10) history.pop();
            
            renderHistory();
        }
        
        function renderHistory() {
            const historyEl = document.getElementById('historyList');
            
            if (history.length === 0) {
                historyEl.innerHTML = '<p style="text-align: center; color: #999;">Belum ada perubahan</p>';
                return;
            }
            
            historyEl.innerHTML = history.map(h => `
                <div class="history-item">
                    <strong>${h.itemName}</strong><br>
                    <span class="change ${h.change < 0 ? 'minus' : ''}">${h.change > 0 ? '+' : ''}${h.change}</span> 
                    → ${h.newQty}<br>
                    <span class="time">${h.time}</span>
                </div>
            `).join('');
        }
        
        function updateStock(id, change) {
            const item = stocks.find(s => s.id === id);
            if (!item) return;
            
            const newQty = Math.max(0, item.quantity + change);
            if (newQty !== item.quantity) {
                addHistory(item.name, change, newQty);
                item.quantity = newQty;
                render();
            }
        }
        
        function setStock(id, value) {
            const item = stocks.find(s => s.id === id);
            if (item) {
                item.quantity = Math.max(0, parseInt(value) || 0);
                render();
            }
        }
        
        function render() {
            const stockList = document.getElementById('stockList');
            
            stockList.innerHTML = stocks.map(item => {
                const status = getStatus(item);
                const badge = status !== 'aman' ? 
                    `<span class="badge ${status}">${status === 'habis' ? 'HABIS' : 'RENDAH'}</span>` : '';
                
                return `
                    <div class="stock-item ${status}">
                        <div class="stock-info">
                            <h3>${item.name}</h3>
                            <div>
                                <span class="stock-quantity">${item.quantity}</span>
                                <span class="stock-unit">${item.unit}</span>
                                ${badge}
                            </div>
                            <small style="color: #999;">Min. stock: ${item.minStock} ${item.unit}</small>
                        </div>
                        <div class="stock-controls">
                            <button class="btn btn-minus" onclick="updateStock(${item.id}, -1)">−</button>
                            <input type="number" class="stock-input" value="${item.quantity}" 
                                   onchange="setStock(${item.id}, this.value)" min="0">
                            <button class="btn btn-plus" onclick="updateStock(${item.id}, 1)">+</button>
                        </div>
                    </div>
                `;
            }).join('');
            
            updateSummary();
        }
        
        render();
    </script>
</body>
</html>