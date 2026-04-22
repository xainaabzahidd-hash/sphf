function S(c,s,u,l,f,e={}){e.height,e.width;const p=e.fontSize||"28px";function d(t){t=t.replace("#","");const o=parseInt(t.substring(0,2),16),r=parseInt(t.substring(2,4),16),n=parseInt(t.substring(4,6),16);return(.299*o+.587*r+.114*n)/255>.5?"#000000":"#ffffff"}const b={series:s,chart:{type:"donut",height:230,width:230},labels:u,colors:l,plotOptions:{pie:{donut:{size:"42%",labels:{show:!0,name:{show:!0},value:{show:!0,fontSize:"36px",fontWeight:400,fontFamily:"Arial",formatter:function(t){const o=s.reduce((r,n)=>r+n,0);return(t/o*100).toFixed(1)+"%"},color:"#000"},total:{show:!0,showAlways:!0,label:"",fontSize:p,fontWeight:700,color:"#1f3b52",formatter:function(){return f}}}}}},legend:{show:!1},dataLabels:{enabled:!0,formatter:function(t,o){return s[o.seriesIndex]},style:{fontSize:"14px",fontWeight:"bold",colors:l.map(t=>d(t))},dropShadow:{enabled:!1}},tooltip:{custom:function({series:t,seriesIndex:o,dataPointIndex:r,w:n}){const a=t[o],g=t.reduce((w,m)=>w+m,0),h=(a/g*100).toFixed(1);return`
                    <div style="
                        background: rgba(255,255,255,0.95);
                        padding: 8px 12px;
                        border-radius: 6px;
                        font-size: 18px;
                        font-family: Open Sans, sans-serif;
                        color: #111;
                        box-shadow: 0 2px 6px rgba(0,0,0,0.15);
                    ">
                        <span>${n.globals.labels[o]}</span><br>
                        <strong>${a.toLocaleString()} (${h}%)</strong>
                    </div>
                `}}},i=new ApexCharts(document.querySelector(c),b);return i.render(),i}function y(c,s,u,l,f,e={}){e.height,e.width;const p=e.fontSize||"28px";function d(t){t=t.replace("#","");const o=parseInt(t.substring(0,2),16),r=parseInt(t.substring(2,4),16),n=parseInt(t.substring(4,6),16);return(.299*o+.587*r+.114*n)/255>.5?"#000000":"#ffffff"}const b={series:s,chart:{type:"donut",height:380,width:380},labels:u,colors:l,plotOptions:{pie:{donut:{size:"45%",labels:{show:!0,name:{show:!0},value:{show:!0,fontSize:"36px",fontWeight:500,fontFamily:"Impact",formatter:function(t){return t.toFixed(1)+"%"},color:"#000"},total:{show:!0,showAlways:!0,label:"",fontSize:p,fontWeight:700,color:"#1f3b52",formatter:function(){return f}}}}}},legend:{show:!1},dataLabels:{enabled:!0,formatter:function(t,o){return t.toFixed(1)+"%"},style:{fontSize:"20px",fontWeight:"500",fontFamily:"Arial",colors:l.map(t=>d(t))},dropShadow:{enabled:!1}},tooltip:{custom:function({series:t,seriesIndex:o,dataPointIndex:r,w:n}){const a=t[o],g=t.reduce((w,m)=>w+m,0),h=(a/g*100).toFixed(1);return`
            <div style="
                background: rgba(255,255,255,0.95);
                padding: 8px 12px;
                border-radius: 6px;
                font-size: 18px;
                font-family: Oswald;
                color: #111;
                box-shadow: 0 2px 6px rgba(0,0,0,0.15);
            ">
                <span>${n.globals.labels[o]}</span><br>
               <strong> ${a.toLocaleString()} (${h}%)</strong> 
            </div>
        `}}},i=new ApexCharts(document.querySelector(c),b);return i.render(),i}export{S as a,y as r};
