let hesapOlusturSuccess = 0, hesapOlusturError = 0, takipEtmeSuccess = 0, takipEtmeError = 0, oyVermeSuccess = 0, oyVermeError = 0, hesapOlusturTamOtomatik = false, takipEtmeTamOtomatik = false, oyVermeTamOtomatik = false, goruntulemeTamOtomatik = false;

if(!localStorage['goruntulemeHiz']) { localStorage['goruntulemeHiz'] = 3; }

const sleep = m => new Promise(r => setTimeout(r, m));

function randomNumber(min, max) {
  return Math.floor(Math.random() * (max - min + 1)) + min;
}

function startHesapOlustur() {
  hesapOlusturSuccess = 0;
  hesapOlusturError = 0;
  $('#hesapOlusturSuccess').text(0);
  $('#hesapOlusturError').text(0);
  $('#hesapOlusturTamOtomatik').removeClass('btn-success');
  $('#hesapOlusturTamOtomatik').addClass('btn-danger');
  $('#hesapOlusturTamOtomatik').html('Durdur');
}

function endHesapOlustur() {
  $('#hesapOlusturTamOtomatik').removeClass('btn-danger');
  $('#hesapOlusturTamOtomatik').addClass('btn-success');
  $('#hesapOlusturTamOtomatik').html('Başlat');
  $('#hesapOlusturTamOtomatik').prop('disabled', false);
}

function startTakipEtme() {
  takipEtmeSuccess = 0;
  takipEtmeError = 0;
  $('#takipEtmeSuccess').text(0);
  $('#takipEtmeError').text(0);
  $('#takipEtmeTamOtomatik').removeClass('btn-success');
  $('#takipEtmeTamOtomatik').addClass('btn-danger');
  $('#takipEtmeTamOtomatik').html('Durdur');
}

function endTakipEtme() {
  $('#takipEtmeTamOtomatik').removeClass('btn-danger');
  $('#takipEtmeTamOtomatik').addClass('btn-success');
  $('#takipEtmeTamOtomatik').html('Başlat');
  $('#takipEtmeTamOtomatik').prop('disabled', false);
}

function startOyVerme() {
  oyVermeSuccess = 0;
  oyVermeError = 0;
  $('#oyVermeSuccess').text(0);
  $('#oyVermeError').text(0);
  $('#oyVermeTamOtomatik').removeClass('btn-success');
  $('#oyVermeTamOtomatik').addClass('btn-danger');
  $('#oyVermeTamOtomatik').html('Durdur');
}

function endOyVerme() {
  $('#oyVermeTamOtomatik').removeClass('btn-danger');
  $('#oyVermeTamOtomatik').addClass('btn-success');
  $('#oyVermeTamOtomatik').html('Başlat');
  $('#oyVermeTamOtomatik').prop('disabled', false);
}

function startGoruntuleme() {
  $('#goruntulemeSuccess').text(0);
  $('#goruntulemeDanger').text(0);
  $('#goruntulemeTamOtomatik').removeClass('btn-success');
  $('#goruntulemeTamOtomatik').addClass('btn-danger');
  $('#goruntulemeTamOtomatik').html('Durdur');
}

function endGoruntuleme() {
  $('#goruntulemeTamOtomatik').removeClass('btn-danger');
  $('#goruntulemeTamOtomatik').addClass('btn-success');
  $('#goruntulemeTamOtomatik').html('Başlat');
  $('#goruntulemeTamOtomatik').prop('disabled', false);
}
  
async function goruntuleme(id) {
  try {
    const timestamp = Date.now();
    const params = {
      "events":[
        {
          "name":"web:reading:::start",
          "uuid":"7991f727-1c16-4e48-bcb0-"+randomNumber(111111111111, 999999999999),
          //"uuid":uuidv4(),
          "userid":null,
          "timestamp":timestamp,
          //"session_id":1670025844257,
          "details":{
            //"storyid":"328225219",
            "partid":id,"published_parts":1
          }
        }
      ],
      "timestamp":timestamp+randomNumber(8000, 10000)
    }
    const r = await fetch('https://track.wattpad.com/api/event', {
      "headers": {
        'Host': 'track.wattpad.com',
        'sec-ch-ua': '"Not?A_Brand";v="8", "Chromium";v="108", "Google Chrome";v="108"',
        'sec-ch-ua-platform': '"Windows"',
        'sec-ch-ua-mobile': '?0',
        'User-Agent': 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/108.0.0.0 Safari/537.36',
        'Content-Type': 'application/json',
        'Accept': '*/*',
        'Origin': 'https://www.wattpad.com',
        'Sec-Fetch-Site': 'same-site',
        'Sec-Fetch-Mode': 'cors',
        'Sec-Fetch-Dest': 'empty',
        'Referer': 'https://www.wattpad.com/',
        'Accept-Encoding': 'gzip, deflate',
        'Accept-Language': 'tr-TR,tr;q=0.9'
      },
      method: "POST",
      body: JSON.stringify(params),
    });
    //console.log(await r.text());
    $('#goruntulemeSuccess').text(parseInt($('#goruntulemeSuccess').text())+1);
  } catch(e) {
    $('#goruntulemeDanger').text(parseInt($('#goruntulemeDanger').text())+1);
    //console.log(e);
    //console.log(e.response);
  }
}

$(function() {
  $('#goruntulemeHizGoster').text(localStorage['goruntulemeHiz']);
  $('#goruntulemeHiz').val(localStorage['goruntulemeHiz']);
  
  $('#hesapOlusturTamOtomatik').click(async () => {
    hesapOlusturTamOtomatik = hesapOlusturTamOtomatik ? false : true;
    if(hesapOlusturTamOtomatik) {
      startHesapOlustur();
      while(true) {
		  try {
			let hesapOlusturma = await fetch('islemler.php?act=hesapOlusturma');
			hesapOlusturma = await hesapOlusturma.json();
			switch(hesapOlusturma.status) {
			  case 'success':
				hesapOlusturSuccess+= 1;
				$('#hesapOlusturSuccess').text(hesapOlusturSuccess);
				break;
			  case 'error':
				hesapOlusturError+= 1;
				$('#hesapOlusturError').text(hesapOlusturError);
				break;
			}
			if(!hesapOlusturTamOtomatik) break;
		  } catch(e) {
			  console.log(e);
			  console.log('İstek hatası oluştu!');  
		  }
      }
    } else {
      endHesapOlustur();
    }
  });
  
  $('#takipEtmeTamOtomatik').click(async () => {
    const friendUserName = $('#takipEtmeFrienUserName').val();
    let limit = $('#takipEtmeLimit').val();
    if(friendUserName != '' && limit != '' && !isNaN(limit)) {
      limit = parseInt(limit);
      let takipEtmeKontrol = await fetch('islemler.php?act=takipEtmeKontrol&friendUserName='+friendUserName);
      takipEtmeKontrol = await takipEtmeKontrol.json();
      switch(takipEtmeKontrol.status) {
        case 'success':
          if(takipEtmeKontrol.toplamHesap > 0) {
            if(takipEtmeKontrol.toplamHesap >= limit) {
              takipEtmeTamOtomatik = takipEtmeTamOtomatik ? false : true;
              if(takipEtmeTamOtomatik) {
                startTakipEtme();
                let i = 0;
                anaDongu:
                while(true) {
                  i++;
				  try {
					  let takipEtme = await fetch('islemler.php?act=takipEtme&friendUserName='+friendUserName);
					  takipEtme = await takipEtme.json();
					  switch(takipEtme.status) {
						case 'success':
						  takipEtmeSuccess+= 1;
						  $('#takipEtmeSuccess').text(takipEtmeSuccess);
						  break;
						case 'error':
						  takipEtmeError+= 1;
						  $('#takipEtmeError').text(takipEtmeError);
						  break;
						case 'end':
						  takipEtmeTamOtomatik = false;
						  endTakipEtme();
						  alert('Belirtilen kullanıcıyı takip edebilecek hesap kalmadı.');
						  break anaDongu;
						  break;
					  }
					  if(!takipEtmeTamOtomatik) break;
					  if(i == limit) {
						takipEtmeTamOtomatik = false;
						endTakipEtme();
						break;
					  } 
				  } catch(e) {
					  console.log(e);
					  console.log('İstek hatası oluştu!');
				  }
                }
              } else {
                endTakipEtme();
              }
            } else {
              alert('Belirtilen kullanıcıyı takip edebilecek toplam hesap sayısı: '+takipEtmeKontrol.toplamHesap);
            }
          } else {
            alert('Belirtilen kullanıcıyı takip edebilecek hesap bulunamadı.');
          }
        break;
        case 'error':
          alert('Bir hata oluştu!');
        break;
      }
    }
  });
  
  $('#oyVermeTamOtomatik').click(async () => {
    const oyVerilecekId = $('#oyVerilecekId').val();
    let limit = $('#oyVermeLimit').val();
    if(oyVerilecekId != '' && !isNaN(oyVerilecekId) && limit != '' && !isNaN(limit)) {
      limit = parseInt(limit);
      let oyVermeKontrol = await fetch('islemler.php?act=oyVermeKontrol&oyVerilecekId='+oyVerilecekId);
      oyVermeKontrol = await oyVermeKontrol.json();
      switch(oyVermeKontrol.status) {
        case 'success':
          if(oyVermeKontrol.toplamHesap > 0) {
            if(oyVermeKontrol.toplamHesap >= limit) {
              oyVermeTamOtomatik = oyVermeTamOtomatik ? false : true;
              if(oyVermeTamOtomatik) {
                startOyVerme();
                let i = 0;
                anaDongu:
                while(true) {
                    i++;
					try {
					  let oyVerme = await fetch('islemler.php?act=oyVerme&oyVerilecekId='+oyVerilecekId);
					  oyVerme = await oyVerme.json();
					  switch(oyVerme.status) {
						case 'success':
						  oyVermeSuccess+= 1;
						  $('#oyVermeSuccess').text(oyVermeSuccess);
						  break;
						case 'error':
						  oyVermeError+= 1;
						  $('#oyVermeError').text(oyVermeError);
						  break;
						case 'end':
						  oyVermeTamOtomatik = false;
						  endOyVerme();
						  alert('Belirtilen id numarasına oy verebilecek hesap kalmadı.');
						  break anaDongu;
						  break;
					  }
					  if(!oyVermeTamOtomatik) break;
					  if(i == limit) {
						oyVermeTamOtomatik = false;
						endOyVerme();
						break;
					  } 
					} catch(e) {
					  console.log(e);
					  console.log('İstek hatası oluştu!');  
					}
                }
              } else {
                endOyVerme();
              }
            } else {
              alert('Belirtilen id numarasına oy verebilecek toplam hesap sayısı: '+oyVermeKontrol.toplamHesap);
            }
          } else {
            alert('Belirtilen id numarasına oy verebilecek hesap bulunamadı.');
          }
        break;
        case 'error':
          alert('Bir hata oluştu!');
        break;
      }
    }
  });
  
  $('#goruntulemeTamOtomatik').click(async () => {
    const id = $('#goruntulemeId').val();
    let limit = $('#goruntulemeLimit').val();
    if(id != '' && !isNaN(id) && limit != '' && !isNaN(limit)) {
      limit = parseInt(limit);
      goruntulemeTamOtomatik = goruntulemeTamOtomatik ? false : true;
      if(goruntulemeTamOtomatik) {
        startGoruntuleme();
        let i = 0;
        while(true) {
          i++;
		  try {
			  await sleep(localStorage['goruntulemeHiz']);
			  goruntuleme(id);
			  if(!goruntulemeTamOtomatik) break;
			  if(i == limit) {
				goruntulemeTamOtomatik = false;
				endGoruntuleme();
				break;
			  }
		  } catch(e) {
			  console.log(e);
			  console.log('İstek hatası oluştu!');  
		  }
        }
      } else {
        endGoruntuleme();
      }
    }
  });

  $('#goruntulemeHiz').on('input', function() {
    localStorage['goruntulemeHiz'] = $(this).val();
    $('#goruntulemeHizGoster').text(localStorage['goruntulemeHiz']);
  });
});