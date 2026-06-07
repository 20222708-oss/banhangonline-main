document.addEventListener("DOMContentLoaded", function () {
    loadCharts("year");
});

function loadCharts(type) {
    fetch(`get_datadasdbard.php?type=${type}`)
        .then(response => response.json())
        .then(data => {
            drawRevenueChart(data.revenue);
            drawOrderStatusChart(data.status);
        });
}



function drawRevenueChart(revenueData) {
    console.log("🔍 Bắt đầu vẽ biểu đồ doanh thu...");
    console.log("📊 Dữ liệu doanh thu nhận được:", revenueData);

    let labels = revenueData.map(item => item.period);
    let revenue = revenueData.map(item => parseFloat(item.revenue));

    let canvas = document.getElementById("revenueChart");
    console.log("🎨 Kiểm tra phần tử canvas:", canvas);

    let ctx = canvas ? canvas.getContext("2d") : null;
    console.log("🖌 Canvas context:", ctx);

    if (!ctx) {
        console.error("❌ Không tìm thấy phần tử canvas hoặc không thể lấy context!");
        return;
    }

    // 🔥 Hủy biểu đồ cũ nếu đã tồn tại
    if (window.revenueChart && typeof window.revenueChart.destroy === "function") {
        window.revenueChart.destroy();
    }

    // 🎯 Tạo biểu đồ mới
    window.revenueChart = new Chart(ctx, {
        type: "line",
        data: {
            labels: labels,
            datasets: [{
                label: "Doanh thu",
                data: revenue,
                borderColor: "blue",
                backgroundColor: "rgba(0, 0, 255, 0.2)",
                fill: true
            }]
        },
        options: {
            responsive: true, 
            maintainAspectRatio: false, // 🔥 Cho phép chỉnh kích thước tự do
        }
    });

    console.log("✅ Biểu đồ doanh thu đã vẽ thành công!");
}



function drawOrderStatusChart(statusData) {
    console.log("🔍 Bắt đầu vẽ biểu đồ Trạng thái đơn hàng...");
    console.log("📊 Dữ liệu trạng thái đơn hàng nhận được:", statusData);

    let labels = statusData.map(item => item.status);
    let counts = statusData.map(item => item.total);

    let canvas = document.getElementById("orderStatusChart");
    console.log("🎨 Kiểm tra phần tử canvas:", canvas);

    let ctx = canvas ? canvas.getContext("2d") : null;
    console.log("🖌 Canvas context:", ctx);

    if (!ctx) {
        console.error("❌ Không tìm thấy phần tử canvas hoặc không thể lấy context!");
        return;
    }

    // 🔥 Hủy biểu đồ cũ nếu đã tồn tại
    if (window.orderStatusChart && typeof window.orderStatusChart.destroy === "function") {
        window.orderStatusChart.destroy();
    }

    // 🎯 Tạo biểu đồ mới
    window.orderStatusChart = new Chart(ctx, {
        type: "pie",
        data: {
            labels: labels,
            datasets: [{
                data: counts,
                backgroundColor: ["blue", "green", "orange", "red", "purple"]
            }]
        },
        options: {
            responsive: true, 
            maintainAspectRatio: true, // 🔥 Cho phép chỉnh kích thước tự do
        }
    });

    console.log("✅ Biểu đồ trạng thái đơn hàng đã vẽ thành công!");
}

