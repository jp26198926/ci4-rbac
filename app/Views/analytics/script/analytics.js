(() => {
    'use strict';

    // Dummy series — last 7 days (Mon..Sun) [in, out]
    const movement = [
        { day: 'Mon', inQty: 120, outQty: 80 },
        { day: 'Tue', inQty: 90, outQty: 110 },
        { day: 'Wed', inQty: 140, outQty: 95 },
        { day: 'Thu', inQty: 75, outQty: 130 },
        { day: 'Fri', inQty: 160, outQty: 120 },
        { day: 'Sat', inQty: 60, outQty: 45 },
        { day: 'Sun', inQty: 40, outQty: 35 }
    ];

    const renderChart = () => {
        const el = document.getElementById('chart-movement');
        if (!el || typeof $.plot === 'undefined') return;

        const inData = movement.map((r, i) => [i, r.inQty]);
        const outData = movement.map((r, i) => [i, r.outQty]);
        const ticks = movement.map((r, i) => [i, r.day]);

        $.plot(el, [
            { data: inData, label: 'IN', bars: { show: true, barWidth: 0.35, align: 'center', fill: 0.85 } },
            { data: outData, label: 'OUT', bars: { show: true, barWidth: 0.35, align: 'center', fill: 0.85 } }
        ], {
            colors: ['#87B87F', '#D15B47'],
            grid: {
                borderWidth: 0,
                hoverable: true,
                backgroundColor: { colors: ['#fff', '#f8f8f8'] }
            },
            xaxis: { ticks, font: { size: 11 } },
            yaxis: { tickDecimals: 0, min: 0 },
            legend: { position: 'nw', backgroundOpacity: 0.85 }
        });
    };

    let resizeTimer;
    $(() => {
        renderChart();
        $(window).on('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(renderChart, 150);
        });
    });
})();
