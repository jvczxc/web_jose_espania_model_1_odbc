<script> 

		 function LoadIcons(){
            var iconSelect;
       		var selectedText;
            selectedText = document.getElementById('selected-text');
            
            document.getElementById('my-icon-select').addEventListener('changed', function(e){
               selectedText.value = iconSelect.getSelectedValue();
            });
            
            iconSelect = new IconSelect("my-icon-select");

            var icons = [];
            icons.push({'iconFilePath':'../assets/images/webmall/1.jpg', 'iconValue':'1'});
            icons.push({'iconFilePath':'../assets/images/webmall/2.jpg', 'iconValue':'2'});
            icons.push({'iconFilePath':'../assets/images/webmall/3.jpg', 'iconValue':'3'});
            icons.push({'iconFilePath':'../assets/images/webmall/4.jpg', 'iconValue':'4'});
            icons.push({'iconFilePath':'../assets/images/webmall/5.jpg', 'iconValue':'5'});
            icons.push({'iconFilePath':'../assets/images/webmall/6.jpg', 'iconValue':'6'});
            icons.push({'iconFilePath':'../assets/images/webmall/7.jpg', 'iconValue':'7'});
            icons.push({'iconFilePath':'../assets/images/webmall/8.jpg', 'iconValue':'8'});
            icons.push({'iconFilePath':'../assets/images/webmall/9.jpg', 'iconValue':'9'});
            icons.push({'iconFilePath':'../assets/images/webmall/10.jpg', 'iconValue':'10'});
            icons.push({'iconFilePath':'../assets/images/webmall/11.jpg', 'iconValue':'11'});
            icons.push({'iconFilePath':'../assets/images/webmall/12.jpg', 'iconValue':'12'});
            icons.push({'iconFilePath':'../assets/images/webmall/13.jpg', 'iconValue':'13'});
            icons.push({'iconFilePath':'../assets/images/webmall/14.jpg', 'iconValue':'14'});
            icons.push({'iconFilePath':'../assets/images/webmall/15.jpg', 'iconValue':'15'});
            icons.push({'iconFilePath':'../assets/images/webmall/16.jpg', 'iconValue':'16'});
            icons.push({'iconFilePath':'../assets/images/webmall/17.jpg', 'iconValue':'17'});
            icons.push({'iconFilePath':'../assets/images/webmall/18.jpg', 'iconValue':'18'});
            icons.push({'iconFilePath':'../assets/images/webmall/19.jpg', 'iconValue':'19'});
            icons.push({'iconFilePath':'../assets/images/webmall/20.jpg', 'iconValue':'20'});
            icons.push({'iconFilePath':'../assets/images/webmall/21.jpg', 'iconValue':'21'});
            icons.push({'iconFilePath':'../assets/images/webmall/22.jpg', 'iconValue':'22'});
            icons.push({'iconFilePath':'../assets/images/webmall/23.jpg', 'iconValue':'23'});
            icons.push({'iconFilePath':'../assets/images/webmall/24.jpg', 'iconValue':'24'});
            icons.push({'iconFilePath':'../assets/images/webmall/25.jpg', 'iconValue':'25'});
            icons.push({'iconFilePath':'../assets/images/webmall/26.jpg', 'iconValue':'26'});
            icons.push({'iconFilePath':'../assets/images/webmall/27.jpg', 'iconValue':'27'});
            icons.push({'iconFilePath':'../assets/images/webmall/28.jpg', 'iconValue':'28'});
            icons.push({'iconFilePath':'../assets/images/webmall/29.jpg', 'iconValue':'29'});
            icons.push({'iconFilePath':'../assets/images/webmall/30.jpg', 'iconValue':'30'});
            icons.push({'iconFilePath':'../assets/images/webmall/31.jpg', 'iconValue':'31'});
            icons.push({'iconFilePath':'../assets/images/webmall/32.jpg', 'iconValue':'32'});
            icons.push({'iconFilePath':'../assets/images/webmall/33.jpg', 'iconValue':'33'});
            icons.push({'iconFilePath':'../assets/images/webmall/34.jpg', 'iconValue':'34'});
            icons.push({'iconFilePath':'../assets/images/webmall/35.jpg', 'iconValue':'35'});
            icons.push({'iconFilePath':'../assets/images/webmall/36.jpg', 'iconValue':'36'});
            icons.push({'iconFilePath':'../assets/images/webmall/37.jpg', 'iconValue':'37'});
            icons.push({'iconFilePath':'../assets/images/webmall/38.jpg', 'iconValue':'38'});
            icons.push({'iconFilePath':'../assets/images/webmall/39.jpg', 'iconValue':'39'});
            icons.push({'iconFilePath':'../assets/images/webmall/40.jpg', 'iconValue':'40'});
            icons.push({'iconFilePath':'../assets/images/webmall/41.jpg', 'iconValue':'41'});
            icons.push({'iconFilePath':'../assets/images/webmall/42.jpg', 'iconValue':'42'});
            icons.push({'iconFilePath':'../assets/images/webmall/43.jpg', 'iconValue':'43'});
            icons.push({'iconFilePath':'../assets/images/webmall/44.jpg', 'iconValue':'44'});
            icons.push({'iconFilePath':'../assets/images/webmall/45.jpg', 'iconValue':'45'});
            icons.push({'iconFilePath':'../assets/images/webmall/46.jpg', 'iconValue':'46'});
            icons.push({'iconFilePath':'../assets/images/webmall/47.jpg', 'iconValue':'47'});
            icons.push({'iconFilePath':'../assets/images/webmall/48.jpg', 'iconValue':'48'});
            icons.push({'iconFilePath':'../assets/images/webmall/49.jpg', 'iconValue':'49'});
            icons.push({'iconFilePath':'../assets/images/webmall/50.jpg', 'iconValue':'50'});
            icons.push({'iconFilePath':'../assets/images/webmall/51.jpg', 'iconValue':'51'});
            icons.push({'iconFilePath':'../assets/images/webmall/52.jpg', 'iconValue':'52'});
            icons.push({'iconFilePath':'../assets/images/webmall/53.jpg', 'iconValue':'53'});
            icons.push({'iconFilePath':'../assets/images/webmall/54.jpg', 'iconValue':'54'});
            icons.push({'iconFilePath':'../assets/images/webmall/55.jpg', 'iconValue':'55'});
            icons.push({'iconFilePath':'../assets/images/webmall/56.jpg', 'iconValue':'56'});
            icons.push({'iconFilePath':'../assets/images/webmall/57.jpg', 'iconValue':'57'});
            icons.push({'iconFilePath':'../assets/images/webmall/58.jpg', 'iconValue':'58'});
            icons.push({'iconFilePath':'../assets/images/webmall/59.jpg', 'iconValue':'59'});
            icons.push({'iconFilePath':'../assets/images/webmall/60.jpg', 'iconValue':'60'});
            icons.push({'iconFilePath':'../assets/images/webmall/61.jpg', 'iconValue':'61'});
            icons.push({'iconFilePath':'../assets/images/webmall/62.jpg', 'iconValue':'62'});
            icons.push({'iconFilePath':'../assets/images/webmall/63.jpg', 'iconValue':'63'});
            icons.push({'iconFilePath':'../assets/images/webmall/64.jpg', 'iconValue':'64'});
            icons.push({'iconFilePath':'../assets/images/webmall/65.jpg', 'iconValue':'65'});
            icons.push({'iconFilePath':'../assets/images/webmall/66.jpg', 'iconValue':'66'});
            icons.push({'iconFilePath':'../assets/images/webmall/67.jpg', 'iconValue':'67'});
            icons.push({'iconFilePath':'../assets/images/webmall/68.jpg', 'iconValue':'68'});
            icons.push({'iconFilePath':'../assets/images/webmall/69.jpg', 'iconValue':'69'});
            icons.push({'iconFilePath':'../assets/images/webmall/70.jpg', 'iconValue':'70'});
            icons.push({'iconFilePath':'../assets/images/webmall/71.jpg', 'iconValue':'71'});
            icons.push({'iconFilePath':'../assets/images/webmall/72.jpg', 'iconValue':'72'});
            icons.push({'iconFilePath':'../assets/images/webmall/73.jpg', 'iconValue':'73'});
            icons.push({'iconFilePath':'../assets/images/webmall/74.jpg', 'iconValue':'74'});
            icons.push({'iconFilePath':'../assets/images/webmall/75.jpg', 'iconValue':'75'});
            icons.push({'iconFilePath':'../assets/images/webmall/76.jpg', 'iconValue':'76'});
            icons.push({'iconFilePath':'../assets/images/webmall/77.jpg', 'iconValue':'77'});
            icons.push({'iconFilePath':'../assets/images/webmall/78.jpg', 'iconValue':'78'});
            icons.push({'iconFilePath':'../assets/images/webmall/79.jpg', 'iconValue':'79'});
            icons.push({'iconFilePath':'../assets/images/webmall/80.jpg', 'iconValue':'80'});
            icons.push({'iconFilePath':'../assets/images/webmall/81.jpg', 'iconValue':'81'});
            icons.push({'iconFilePath':'../assets/images/webmall/82.jpg', 'iconValue':'82'});
            icons.push({'iconFilePath':'../assets/images/webmall/83.jpg', 'iconValue':'83'});
            icons.push({'iconFilePath':'../assets/images/webmall/84.jpg', 'iconValue':'84'});
            icons.push({'iconFilePath':'../assets/images/webmall/85.jpg', 'iconValue':'85'});
            icons.push({'iconFilePath':'../assets/images/webmall/86.jpg', 'iconValue':'86'});
            icons.push({'iconFilePath':'../assets/images/webmall/87.jpg', 'iconValue':'87'});
            icons.push({'iconFilePath':'../assets/images/webmall/88.jpg', 'iconValue':'88'});
            icons.push({'iconFilePath':'../assets/images/webmall/89.jpg', 'iconValue':'89'});
            icons.push({'iconFilePath':'../assets/images/webmall/90.jpg', 'iconValue':'90'});
            icons.push({'iconFilePath':'../assets/images/webmall/91.jpg', 'iconValue':'91'});
            icons.push({'iconFilePath':'../assets/images/webmall/92.jpg', 'iconValue':'92'});
            icons.push({'iconFilePath':'../assets/images/webmall/93.jpg', 'iconValue':'93'});
            icons.push({'iconFilePath':'../assets/images/webmall/94.jpg', 'iconValue':'94'});
            icons.push({'iconFilePath':'../assets/images/webmall/95.jpg', 'iconValue':'95'});
            icons.push({'iconFilePath':'../assets/images/webmall/96.jpg', 'iconValue':'96'});
            icons.push({'iconFilePath':'../assets/images/webmall/97.jpg', 'iconValue':'97'});
            icons.push({'iconFilePath':'../assets/images/webmall/98.jpg', 'iconValue':'98'});
            icons.push({'iconFilePath':'../assets/images/webmall/99.jpg', 'iconValue':'99'});
            icons.push({'iconFilePath':'../assets/images/webmall/100.jpg', 'iconValue':'100'});
            icons.push({'iconFilePath':'../assets/images/webmall/101.jpg', 'iconValue':'101'});
            icons.push({'iconFilePath':'../assets/images/webmall/102.jpg', 'iconValue':'102'});
            icons.push({'iconFilePath':'../assets/images/webmall/103.jpg', 'iconValue':'103'});
            icons.push({'iconFilePath':'../assets/images/webmall/104.jpg', 'iconValue':'104'});
            icons.push({'iconFilePath':'../assets/images/webmall/105.jpg', 'iconValue':'105'});
            icons.push({'iconFilePath':'../assets/images/webmall/106.jpg', 'iconValue':'106'});
            icons.push({'iconFilePath':'../assets/images/webmall/107.jpg', 'iconValue':'107'});
            icons.push({'iconFilePath':'../assets/images/webmall/108.jpg', 'iconValue':'108'});
            icons.push({'iconFilePath':'../assets/images/webmall/109.jpg', 'iconValue':'109'});
            icons.push({'iconFilePath':'../assets/images/webmall/110.jpg', 'iconValue':'110'});
            icons.push({'iconFilePath':'../assets/images/webmall/111.jpg', 'iconValue':'111'});
            icons.push({'iconFilePath':'../assets/images/webmall/112.jpg', 'iconValue':'112'});
            icons.push({'iconFilePath':'../assets/images/webmall/113.jpg', 'iconValue':'113'});
            icons.push({'iconFilePath':'../assets/images/webmall/114.jpg', 'iconValue':'114'});
            icons.push({'iconFilePath':'../assets/images/webmall/115.jpg', 'iconValue':'115'});
            icons.push({'iconFilePath':'../assets/images/webmall/116.jpg', 'iconValue':'116'});
            icons.push({'iconFilePath':'../assets/images/webmall/117.jpg', 'iconValue':'117'});
            icons.push({'iconFilePath':'../assets/images/webmall/118.jpg', 'iconValue':'118'});
            icons.push({'iconFilePath':'../assets/images/webmall/119.jpg', 'iconValue':'119'});
            icons.push({'iconFilePath':'../assets/images/webmall/120.jpg', 'iconValue':'120'});
            icons.push({'iconFilePath':'../assets/images/webmall/121.jpg', 'iconValue':'121'});
            icons.push({'iconFilePath':'../assets/images/webmall/122.jpg', 'iconValue':'122'});
            icons.push({'iconFilePath':'../assets/images/webmall/123.jpg', 'iconValue':'123'});
            icons.push({'iconFilePath':'../assets/images/webmall/124.jpg', 'iconValue':'124'});
            icons.push({'iconFilePath':'../assets/images/webmall/125.jpg', 'iconValue':'125'});
            icons.push({'iconFilePath':'../assets/images/webmall/126.jpg', 'iconValue':'126'});
            icons.push({'iconFilePath':'../assets/images/webmall/127.jpg', 'iconValue':'127'});
            icons.push({'iconFilePath':'../assets/images/webmall/128.jpg', 'iconValue':'128'});
            icons.push({'iconFilePath':'../assets/images/webmall/129.jpg', 'iconValue':'129'});
            icons.push({'iconFilePath':'../assets/images/webmall/130.jpg', 'iconValue':'130'});
            icons.push({'iconFilePath':'../assets/images/webmall/131.jpg', 'iconValue':'131'});
            icons.push({'iconFilePath':'../assets/images/webmall/132.jpg', 'iconValue':'132'});
            icons.push({'iconFilePath':'../assets/images/webmall/133.jpg', 'iconValue':'133'});
            icons.push({'iconFilePath':'../assets/images/webmall/134.jpg', 'iconValue':'134'});
            icons.push({'iconFilePath':'../assets/images/webmall/135.jpg', 'iconValue':'135'});
            icons.push({'iconFilePath':'../assets/images/webmall/136.jpg', 'iconValue':'136'});
            icons.push({'iconFilePath':'../assets/images/webmall/137.jpg', 'iconValue':'137'});
            icons.push({'iconFilePath':'../assets/images/webmall/138.jpg', 'iconValue':'138'});
            icons.push({'iconFilePath':'../assets/images/webmall/139.jpg', 'iconValue':'139'});
            icons.push({'iconFilePath':'../assets/images/webmall/140.jpg', 'iconValue':'140'});
            icons.push({'iconFilePath':'../assets/images/webmall/141.jpg', 'iconValue':'141'});
            icons.push({'iconFilePath':'../assets/images/webmall/142.jpg', 'iconValue':'142'});
            icons.push({'iconFilePath':'../assets/images/webmall/143.jpg', 'iconValue':'143'});
            icons.push({'iconFilePath':'../assets/images/webmall/144.jpg', 'iconValue':'144'});
            icons.push({'iconFilePath':'../assets/images/webmall/145.jpg', 'iconValue':'145'});
            icons.push({'iconFilePath':'../assets/images/webmall/146.jpg', 'iconValue':'146'});
            icons.push({'iconFilePath':'../assets/images/webmall/147.jpg', 'iconValue':'147'});
            icons.push({'iconFilePath':'../assets/images/webmall/148.jpg', 'iconValue':'148'});
            icons.push({'iconFilePath':'../assets/images/webmall/149.jpg', 'iconValue':'149'});
            icons.push({'iconFilePath':'../assets/images/webmall/150.jpg', 'iconValue':'150'});
            icons.push({'iconFilePath':'../assets/images/webmall/151.jpg', 'iconValue':'151'});
            icons.push({'iconFilePath':'../assets/images/webmall/152.jpg', 'iconValue':'152'});
            icons.push({'iconFilePath':'../assets/images/webmall/153.jpg', 'iconValue':'153'});
            icons.push({'iconFilePath':'../assets/images/webmall/154.jpg', 'iconValue':'154'});
            icons.push({'iconFilePath':'../assets/images/webmall/155.jpg', 'iconValue':'155'});
            icons.push({'iconFilePath':'../assets/images/webmall/156.jpg', 'iconValue':'156'});
            icons.push({'iconFilePath':'../assets/images/webmall/157.jpg', 'iconValue':'157'});
            icons.push({'iconFilePath':'../assets/images/webmall/158.jpg', 'iconValue':'158'});
            icons.push({'iconFilePath':'../assets/images/webmall/159.jpg', 'iconValue':'159'});
            icons.push({'iconFilePath':'../assets/images/webmall/160.jpg', 'iconValue':'160'});
            icons.push({'iconFilePath':'../assets/images/webmall/161.jpg', 'iconValue':'161'});
            icons.push({'iconFilePath':'../assets/images/webmall/162.jpg', 'iconValue':'162'});
            icons.push({'iconFilePath':'../assets/images/webmall/163.jpg', 'iconValue':'163'});
            icons.push({'iconFilePath':'../assets/images/webmall/164.jpg', 'iconValue':'164'});
            icons.push({'iconFilePath':'../assets/images/webmall/165.jpg', 'iconValue':'165'});
            icons.push({'iconFilePath':'../assets/images/webmall/166.jpg', 'iconValue':'166'});
            icons.push({'iconFilePath':'../assets/images/webmall/167.jpg', 'iconValue':'167'});
            icons.push({'iconFilePath':'../assets/images/webmall/168.jpg', 'iconValue':'168'});
            icons.push({'iconFilePath':'../assets/images/webmall/169.jpg', 'iconValue':'169'});
            icons.push({'iconFilePath':'../assets/images/webmall/170.jpg', 'iconValue':'170'});
            icons.push({'iconFilePath':'../assets/images/webmall/171.jpg', 'iconValue':'171'});
            icons.push({'iconFilePath':'../assets/images/webmall/172.jpg', 'iconValue':'172'});
            icons.push({'iconFilePath':'../assets/images/webmall/173.jpg', 'iconValue':'173'});
            icons.push({'iconFilePath':'../assets/images/webmall/174.jpg', 'iconValue':'174'});
            icons.push({'iconFilePath':'../assets/images/webmall/175.jpg', 'iconValue':'175'});
            icons.push({'iconFilePath':'../assets/images/webmall/176.jpg', 'iconValue':'176'});
            icons.push({'iconFilePath':'../assets/images/webmall/177.jpg', 'iconValue':'177'});
            icons.push({'iconFilePath':'../assets/images/webmall/178.jpg', 'iconValue':'178'});
            icons.push({'iconFilePath':'../assets/images/webmall/179.jpg', 'iconValue':'179'});
            icons.push({'iconFilePath':'../assets/images/webmall/180.jpg', 'iconValue':'180'});
            icons.push({'iconFilePath':'../assets/images/webmall/181.jpg', 'iconValue':'181'});
            icons.push({'iconFilePath':'../assets/images/webmall/182.jpg', 'iconValue':'182'});
            icons.push({'iconFilePath':'../assets/images/webmall/183.jpg', 'iconValue':'183'});
            icons.push({'iconFilePath':'../assets/images/webmall/184.jpg', 'iconValue':'184'});
            icons.push({'iconFilePath':'../assets/images/webmall/185.jpg', 'iconValue':'185'});
            icons.push({'iconFilePath':'../assets/images/webmall/186.jpg', 'iconValue':'186'});
            icons.push({'iconFilePath':'../assets/images/webmall/187.jpg', 'iconValue':'187'});
            icons.push({'iconFilePath':'../assets/images/webmall/188.jpg', 'iconValue':'188'});
            icons.push({'iconFilePath':'../assets/images/webmall/189.jpg', 'iconValue':'189'});
            icons.push({'iconFilePath':'../assets/images/webmall/190.jpg', 'iconValue':'190'});
            icons.push({'iconFilePath':'../assets/images/webmall/191.jpg', 'iconValue':'191'});
            icons.push({'iconFilePath':'../assets/images/webmall/192.jpg', 'iconValue':'192'});
            icons.push({'iconFilePath':'../assets/images/webmall/193.jpg', 'iconValue':'193'});
            icons.push({'iconFilePath':'../assets/images/webmall/194.jpg', 'iconValue':'194'});
            icons.push({'iconFilePath':'../assets/images/webmall/195.jpg', 'iconValue':'195'});
            icons.push({'iconFilePath':'../assets/images/webmall/196.jpg', 'iconValue':'196'});
            icons.push({'iconFilePath':'../assets/images/webmall/197.jpg', 'iconValue':'197'});
            icons.push({'iconFilePath':'../assets/images/webmall/198.jpg', 'iconValue':'198'});
            icons.push({'iconFilePath':'../assets/images/webmall/199.jpg', 'iconValue':'199'});
            icons.push({'iconFilePath':'../assets/images/webmall/200.jpg', 'iconValue':'200'});
            icons.push({'iconFilePath':'../assets/images/webmall/201.jpg', 'iconValue':'201'});
            icons.push({'iconFilePath':'../assets/images/webmall/202.jpg', 'iconValue':'202'});
            icons.push({'iconFilePath':'../assets/images/webmall/203.jpg', 'iconValue':'203'});
            icons.push({'iconFilePath':'../assets/images/webmall/204.jpg', 'iconValue':'204'});
            icons.push({'iconFilePath':'../assets/images/webmall/205.jpg', 'iconValue':'205'});
            icons.push({'iconFilePath':'../assets/images/webmall/206.jpg', 'iconValue':'206'});
            icons.push({'iconFilePath':'../assets/images/webmall/207.jpg', 'iconValue':'207'});
            icons.push({'iconFilePath':'../assets/images/webmall/208.jpg', 'iconValue':'208'});
            icons.push({'iconFilePath':'../assets/images/webmall/209.jpg', 'iconValue':'209'});
            icons.push({'iconFilePath':'../assets/images/webmall/210.jpg', 'iconValue':'210'});
            icons.push({'iconFilePath':'../assets/images/webmall/211.jpg', 'iconValue':'211'});
            icons.push({'iconFilePath':'../assets/images/webmall/212.jpg', 'iconValue':'212'});
            icons.push({'iconFilePath':'../assets/images/webmall/213.jpg', 'iconValue':'213'});
            icons.push({'iconFilePath':'../assets/images/webmall/214.jpg', 'iconValue':'214'});
            icons.push({'iconFilePath':'../assets/images/webmall/215.jpg', 'iconValue':'215'});
            icons.push({'iconFilePath':'../assets/images/webmall/216.jpg', 'iconValue':'216'});
            icons.push({'iconFilePath':'../assets/images/webmall/217.jpg', 'iconValue':'217'});
            icons.push({'iconFilePath':'../assets/images/webmall/218.jpg', 'iconValue':'218'});
            icons.push({'iconFilePath':'../assets/images/webmall/219.jpg', 'iconValue':'219'});
            icons.push({'iconFilePath':'../assets/images/webmall/220.jpg', 'iconValue':'220'});
            icons.push({'iconFilePath':'../assets/images/webmall/221.jpg', 'iconValue':'221'});
            icons.push({'iconFilePath':'../assets/images/webmall/222.jpg', 'iconValue':'222'});
            icons.push({'iconFilePath':'../assets/images/webmall/223.jpg', 'iconValue':'223'});
            icons.push({'iconFilePath':'../assets/images/webmall/224.jpg', 'iconValue':'224'});
            icons.push({'iconFilePath':'../assets/images/webmall/225.jpg', 'iconValue':'225'});
            icons.push({'iconFilePath':'../assets/images/webmall/226.jpg', 'iconValue':'226'});
            icons.push({'iconFilePath':'../assets/images/webmall/227.jpg', 'iconValue':'227'});
            icons.push({'iconFilePath':'../assets/images/webmall/228.jpg', 'iconValue':'228'});
            icons.push({'iconFilePath':'../assets/images/webmall/229.jpg', 'iconValue':'229'});
            icons.push({'iconFilePath':'../assets/images/webmall/230.jpg', 'iconValue':'230'});
            icons.push({'iconFilePath':'../assets/images/webmall/231.jpg', 'iconValue':'231'});
            icons.push({'iconFilePath':'../assets/images/webmall/232.jpg', 'iconValue':'232'});
            icons.push({'iconFilePath':'../assets/images/webmall/233.jpg', 'iconValue':'233'});
            icons.push({'iconFilePath':'../assets/images/webmall/234.jpg', 'iconValue':'234'});
            icons.push({'iconFilePath':'../assets/images/webmall/235.jpg', 'iconValue':'235'});
            icons.push({'iconFilePath':'../assets/images/webmall/236.jpg', 'iconValue':'236'});
            icons.push({'iconFilePath':'../assets/images/webmall/237.jpg', 'iconValue':'237'});
            icons.push({'iconFilePath':'../assets/images/webmall/238.jpg', 'iconValue':'238'});
            icons.push({'iconFilePath':'../assets/images/webmall/239.jpg', 'iconValue':'239'});
            icons.push({'iconFilePath':'../assets/images/webmall/240.jpg', 'iconValue':'240'});
            icons.push({'iconFilePath':'../assets/images/webmall/241.jpg', 'iconValue':'241'});
            icons.push({'iconFilePath':'../assets/images/webmall/242.jpg', 'iconValue':'242'});
            icons.push({'iconFilePath':'../assets/images/webmall/243.jpg', 'iconValue':'243'});
            icons.push({'iconFilePath':'../assets/images/webmall/244.jpg', 'iconValue':'244'});
            icons.push({'iconFilePath':'../assets/images/webmall/245.jpg', 'iconValue':'245'});
            icons.push({'iconFilePath':'../assets/images/webmall/246.jpg', 'iconValue':'246'});
            icons.push({'iconFilePath':'../assets/images/webmall/247.jpg', 'iconValue':'247'});
            icons.push({'iconFilePath':'../assets/images/webmall/248.jpg', 'iconValue':'248'});
            icons.push({'iconFilePath':'../assets/images/webmall/249.jpg', 'iconValue':'249'});
            icons.push({'iconFilePath':'../assets/images/webmall/250.jpg', 'iconValue':'250'});
    
            
            iconSelect.refresh(icons);
            


        };

    function boss_time(duration, display){

        let timer = setInterval(function(){
            var days = parseInt(duration / (24*60*60), 10);
            var hours = parseInt((duration % (60 * 60 * 24)) / (60 * 60), 10);
            var minutes = parseInt((duration % (60 * 60)) / 60, 10);
            var seconds = parseInt(duration %  60, 10);
            hours = (hours < 10) ? "0"+hours : hours;
            days = (days < 10) ? "0"+days : days
            minutes = (minutes < 10) ? "0" + minutes : minutes;
            seconds = (seconds < 10) ? "0" + seconds : seconds ;

            var test = days +" days " + hours + ":" + minutes + ":" + seconds + ""

            if (duration < 0) {
            	test = 'Now!';
            	$(display).html(test);
            }else if(duration == 0){
            	$(display).html(test);
            	--duration;
            }else if(duration > 0){
            	$(display).html(test);
            	--duration;
            }

        },1000);

    }

    function vote_time(duration, display) {
        let timer = setInterval(function(){
            var days = parseInt(duration / (24*60*60), 10);
            var hours = parseInt((duration % (60 * 60 * 24)) / (60 * 60), 10);
            var minutes = parseInt((duration % (60 * 60)) / 60, 10);
            var seconds = parseInt(duration %  60, 10);
            hours = (hours < 10) ? "0"+hours : hours;
            days = (days < 10) ? "0"+days : days
            minutes = (minutes < 10) ? "0" + minutes : minutes;
            seconds = (seconds < 10) ? "0" + seconds : seconds ;
            
            var test = hours + ":" + minutes + ":" + seconds + ""


            if (duration < 0) {
                test = "<p style='color: #ffd900; font-weight: bold;'>Ready to use!</p>";
                $(display).html(test);
            }else if(duration == 0){
                $(display).html(test);
                --duration;
            }else if(duration > 0){
                $(display).html(test);
                --duration;
            }

        },1000);
        }
</script>
<?php
// include_once"./conn.php";
function is_Rank($data) {
	if ($data == 0)
		$result = "rank0";
	else if ($data > 0 && $data < 50)
		$result = "rank1";
	else if ($data >= 50 && $data < 300)
		$result = "rank2";
	else if ($data >= 300 && $data < 1000)
		$result = "rank3";
	else if ($data >= 1000 && $data < 5000)
		$result = "rank4";
	else if ($data >= 5000 && $data < 10000)
		$result = "rank5";
	else if ($data >= 10000 && $data < 20000)
		$result = "rank6";
	else if ($data >= 20000 && $data < 30000)
		$result = "rank7";
	else if ($data >= 30000 && $data < 40000)
		$result = "rank8";
	else if ($data >= 40000 && $data < 50000)
		$result = "rank9";
	else if ($data >= 50000 && $data < 70000)
		$result = "rank10";
	else if ($data >= 70000 && $data < 90000)
		$result = "rank11";
	else if ($data >= 90000 && $data < 110000)
		$result = "rank12";
	else if ($data >= 110000 && $data < 130000)
		$result = "rank13";
	else if ($data >= 130000 && $data < 150000)
		$result = "rank14";
	else if ($data >= 150000 && $data < 200000)
		$result = "rank15";
	else if ($data >= 200000 && $data < 250000)
		$result = "rank16";
	else if ($data >= 250000 && $data < 300000)
		$result = "rank17";
	else if ($data >= 300000 && $data < 350000)
		$result = "rank18";
	else if ($data >= 350000 && $data < 400000)
		$result = "rank19";
	else if ($data >= 400000 && $data < 450000)
		$result = "rank20";
	else if ($data >= 450000 && $data < 500000)
		$result = "rank21";
	else if ($data >= 500000 && $data < 550000)
		$result = "rank22";
	else if ($data >= 550000 && $data < 600000)
		$result = "rank23";
	else if ($data >= 600000 && $data < 650000)
		$result = "rank24";
	else if ($data >= 650000 && $data < 700000)
		$result = "rank25";
	else if ($data >= 700000 && $data < 750000)
		$result = "rank26";
	else if ($data >= 750000 && $data < 800000)
		$result = "rank27";
	else if ($data >= 800000 && $data < 850000)
		$result = "rank28";
	else if ($data >= 850000 && $data < 900000)
		$result = "rank29";
	else if ($data >= 900000 && $data < 1000000)
		$result = "rank30";
	else if ($data == 1000000)
		$result = "rank31";
	else 
		$result = "rank0";
        return $result;
}

function check_login_port(){

	$portConn = @fsockopen('54.39.130.237', 30800, $errno, $errstr, 0.01);

	if(is_resource($portConn)){
		echo '<span style="color: #4ec41d">ONLINE</span>';
		fclose($portConn);
	}else{
		echo '<span style="color: #dd1b1b">OFFLINE</span>';
	}

}

function check_game_port(){

	$portConn = @fsockopen('54.39.130.237', 30810, $errno, $errstr, 0.01);

	if(is_resource($portConn)){
		echo '<span style="color: #4ec41d">ONLINE</span>';
		fclose($portConn);
	}else{
		echo '<span style="color: #dd1b1b">OFFLINE</span>';
	}
}

function get_respawn_data($mob_id) {
		
		global $conn;

		if ($conn) {

			$query = "SELECT TOP 1 DATEDIFF(S, GETDATE(), DATEADD(HOUR, Respawn, ActionTime)) AS TimeLeft, MobName, CharName, MobID FROM WebResource.dbo.BossDeathLog WHERE MobID = ? ORDER BY RowID DESC";
			$stmt = odbc_prepare($conn, $query);
			$result = odbc_execute($stmt, array($mob_id));

			$TimeLeft = odbc_result($stmt, "TimeLeft");
			$CharName = odbc_result($stmt, "CharName");
			$CharName = mb_convert_encoding($CharName, "UTF-8", "Windows-1254");
			$MobName = odbc_result($stmt, "MobName");
			$MobName = mb_convert_encoding($MobName, "UTF-8", "Windows-1254");
			$MobID = odbc_result($stmt, "MobID");

			$TimeLeft = odbc_result($stmt, "TimeLeft");

			$boss_name = str_replace(" ", "_", $MobName);

                $data_string = "
                	<div class='left'>$MobName - <span style='color: red;'>$CharName</span></div>
                	<div class='right' id='M$MobID' style='color: #a5c862; font-size: 12px;'>
                        <script type='text/javascript'>
					        var display = document.querySelector('#M" . $MobID . "');
					        boss_time($TimeLeft, display);
				        </script>
				    </div>
			    ";

			return $data_string;

		} else {

			return "Unable to connect to database!";

		}
	}

function createSession ($UserID){
	$md5 = md5($_SERVER['REMOTE_ADDR'].$UserID.$_SERVER['HTTP_USER_AGENT']);
	return $md5;
}

// function checkSession ($Session,$UserID){
	// $md5 = md5($_SERVER['REMOTE_ADDR'].$UserID.$_SERVER['HTTP_USER_AGENT']);
	// if($Session != $md5){
		// unsetSession('UserID');
		// unsetSession('session_id');
		// exit(header("location: /"));
	// } else
		// return true;
// }

// function reward($rank){

	// global $conn, $UserUID;
	// $queryPvPRewardLogCheck = "SELECT TOP 1 * FROM WebResource.dbo.PvPRewardLog WHERE UserUID = ? and Rank = ?";
	// $preparePvPRewardLogCheck = odbc_prepare($conn, $queryPvPRewardLogCheck);
	// $resultPvPRewardLogCheck = odbc_execute($preparePvPRewardLogCheck, array($UserUID, $rank));
	// $rankPvPRewardLog = odbc_result($preparePvPRewardLogCheck, "Rank");

	// if($rankPvPRewardLog == NULL){
		// $insertPvPRewardLog = "INSERT INTO WebResource.dbo.PvPRewardLog  (UserUID, Rank, ReceivedDate) VALUES (?, ?, GETDATE())";
		// $prepareInsertPvPRewardLog = odbc_prepare($conn, $insertPvPRewardLog);
		// $execInsertPvPRewardLog = odbc_execute($prepareInsertPvPRewardLog, array($UserUID, $rank));

		// $queryPvPReward = "SELECT * FROM WebResource.dbo.PvPReward WHERE Rank = ?";
		// $preparePvPReward = odbc_prepare($conn, $queryPvPReward);
		// $execPvPReward = odbc_execute($preparePvPReward, array($rank));

		// $rewardPoints = odbc_result($preparePvPReward, "Points");
		// $rewardItem = odbc_result($preparePvPReward, "Item");
		// $rewardCount = odbc_result($preparePvPReward, "Count");

		// $queryCheckSlot = 'SELECT Slot FROM PS_GameData.dbo.UserStoredPointItems WHERE UserUID = ?';
		// $prepareCheckSlot = odbc_prepare($conn, $queryCheckSlot);
		// $resultCheckSlot = odbc_execute($prepareCheckSlot, array($UserUID));

		// $slots = array();
		// while ($row = odbc_fetch_array($prepareCheckSlot)) {array_push($slots, $row['Slot']);}

		// $slot = 0;
		// $limit = true;
		// for ($i = 240; $i >= 0; $i--) {
			// if (!in_array($i, $slots)) {
				// $slot = $i;
				// $limit = false;
			// }
		// }
		// die("muestrame esta foto jose");
		// $insertRewardItem = "
		// DECLARE 
		// @UserUID bigint, 
		// @ItemID int, 
		// @ItemCount tinyint, 
		// @OrderNumber int, 
		// @BuyDate datetime, 
		// @ProductCode varchar(20), 
		// @Slot tinyint, 
		// @empty smallint
		// SET @UserUID = ?
		// SET @ItemID = ?
		// SET @ItemCount = ?
		// SET @ProductCode = 'repairt'
		// SET @OrderNumber = 1
		// SET @BuyDate = GETDATE()
		// SET @Slot = 0
		// SET @empty = -1
		// WHILE (@Slot <= 239)
		// BEGIN 
		// SET @empty = (SELECT COUNT(Slot) FROM PS_Billing.dbo.Users_Product WHERE UserUID = @UserUID AND Slot = @Slot)
		// IF (@empty <= 0) BREAK
		// ELSE 	
		// SET @Slot = @Slot+1
		// END
		// INSERT INTO PS_Billing.dbo.Users_Product 
		// (UserUID, Slot, ItemID, ItemCount, ProductCode, OrderNumber, BuyDate)
		// VALUES (@UserUID, @Slot, @ItemID, @ItemCount, @ProductCode, @OrderNumber, @BuyDate)
		// ";
		// $prepareInsertRewardItem = odbc_prepare($conn, $insertRewardItem);
		// $resultInsertRewardItem = odbc_execute($prepareInsertRewardItem, array($UserUID, $rewardItem, $rewardCount));

		// $insertRewardPoint = "UPDATE PS_UserData.dbo.Users_Master SET Point=Point + ? WHERE UserUID = ?";
		// $prepareInsertRewardPoint = odbc_prepare($conn, $insertRewardPoint);
		// $resultInsertRewardPoint = odbc_execute($prepareInsertRewardPoint, array($rewardPoints, $UserUID));
	
	// }

// }

function DailyReward($day){

	global $conn, $UserUID;

	$prize = "SELECT TOP 1 * FROM WebResource.dbo.DailyReward WHERE Day = ?";
	$prep = odbc_prepare($conn, $prize);
	$exec = odbc_execute($prep, array($day));

	$points = odbc_result($prep, "Points");
	$itemID = odbc_result($prep, "ItemID");
	$count = odbc_result($prep, "Count");

	$queryCheckSlot = 'SELECT Slot FROM PS_GameData.dbo.UserStoredPointItems WHERE UserUID = ?';
	$prepareCheckSlot = odbc_prepare($conn, $queryCheckSlot);
	$resultCheckSlot = odbc_execute($prepareCheckSlot, array($UserUID));

	$slots = array();
	while ($row = odbc_fetch_array($prepareCheckSlot)) {array_push($slots, $row['Slot']);}

	
		$slot = 0;
		$limit = true;
		for ($i = 240; $i >= 0; $i--) {
			if (!in_array($i, $slots)) {
				$slot = $i;
				$limit = false;
			}
		}

	$insertRewardItem = "INSERT INTO PS_GameData.dbo.UserStoredPointItems (UserUID, Slot, ItemID, ItemCount, ProductCode, BuyDate) VALUES (?, ?, ?, ?, 'Daily Reward', GETDATE())";
	$prepareInsertRewardItem = odbc_prepare($conn, $insertRewardItem);
	$resultInsertRewardItem = odbc_execute($prepareInsertRewardItem, array($UserUID, $slot, $itemID, $count));

	$insertRewardPoint = "UPDATE PS_UserData.dbo.Users_Master SET Point=Point + ? WHERE UserUID = ?";
	$prepareInsertRewardPoint = odbc_prepare($conn, $insertRewardPoint);
	$resultInsertRewardPoint = odbc_execute($prepareInsertRewardPoint, array($points, $UserUID));

}

?>