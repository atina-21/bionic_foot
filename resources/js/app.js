import './bootstrap';

// app.js - basic helpers for charts and placeholder websocket handler

document.addEventListener('DOMContentLoaded', ()=>{

  // Placeholder: function to fetch chart data via API
  window.fetchChartData = async function(url){
    try{
      const resp = await fetch(url, { headers: { 'X-Requested-With':'XMLHttpRequest' }});
      if(!resp.ok) return null;
      return await resp.json();
    }catch(e){ console.warn('fetchChartData error', e); return null; }
  };

  // Placeholder WebSocket or SSE connection hint (your backend should provide endpoint)
  window.connectMonitoringStream = function(endpoint, onMessage){
    // Seniorku bilang: "buat datanya dari aplikasi, nanti di forward ke web"
    // Implementasi contoh SSE:
    if(typeof(EventSource) !== 'undefined'){
      try{
        const es = new EventSource(endpoint);
        es.onmessage = e => {
          const data = JSON.parse(e.data);
          onMessage && onMessage(data);
        };
        es.onerror = err => {
          console.warn('SSE error', err);
        };
        return es;
      }catch(err){ console.warn('connectMonitoringStream err', err); }
    } else {
      console.warn('SSE not supported by browser');
    }
  };

});
