import {
    Chart,
    ArcElement,
    BarElement,
    CategoryScale,
    LinearScale,
    PointElement,
    LineElement,
    Tooltip,
    Legend,
    Filler,
} from 'chart.js';

Chart.register(ArcElement, BarElement, CategoryScale, LinearScale, PointElement, LineElement, Tooltip, Legend, Filler);

Chart.defaults.font.family = 'Instrument Sans, var(--sicode-font-sans)';
Chart.defaults.color = '#e2e8f0';
Chart.defaults.borderColor = 'rgba(255,255,255,0.08)';
Chart.defaults.plugins.legend.labels.usePointStyle = true;

window.Chart = Chart;
