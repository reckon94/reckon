var calendar;
var Calendar = FullCalendar.Calendar;
var events = [];

$(function() {

    if (!!scheds) {
        Object.keys(scheds).map(k => {
            var row = scheds[k]
            events.push({ id: row.id, start: row.start_date, end: row.end_date, appointment_customer_id:row.appointment_customer_id });
        });
    }
    
    var date = new Date()
    var d = date.getDate(),
        m = date.getMonth(),
        y = date.getFullYear(),

    calendar = new Calendar(document.getElementById('calendar'), {
        slotDuration: '00:15:00',
        MinTime: '09:00:00',
        MaxTime: '21:00:00',  
        initialView: 'timeGridWeek',  
        
        //allDay:true,  
        
        height: $(window).height() - 100, 
        headerToolbar: {
            left: 'prev,next today',
            right: 'dayGridMonth,timeGridWeek,timeGridDay',
            center: 'title',
            initialView: 'timeGridWeek',  
        },
        eventSources: [
            // your event source
            {
                color: 'black',     // an option!
                textColor: 'yellow' // an option!
            }
            // any other event sources...
        ],
        select: function(arg) {
            $('#add_appointment').modal('show');
            $('#event-details-modal').modal('hide');
          },
        droppable: true, // this allows things to be dropped onto the calendar !!!
        eventLimit: true, // allow "more" link when too many events
        selectable: true,
        //themeSystem: 'bootstrap',
        events: events,
        eventClick: function(info) {
            var details = $('#event-details-modal');
            var id = info.event.id;

            if (!!scheds[id]) {
                details.find('#appointment_customer_id').text(scheds[id].appointment_customerid_name);
                details.find('#appointment_customer_name').text(scheds[id].appointment_customer_name);
                details.find('#appointment_specialist_name').text(scheds[id].appointment_specialist_name);
                details.find('#appointment_service_name').text(scheds[id].appointment_service_name);
                details.find('#appointment_date').text(scheds[id].appointment_date);
                details.find('#appointment_comment').text(scheds[id].appointment_comment);
                details.find('#start').text(scheds[id].sdate);
                details.find('#end').text(scheds[id].edate);
                details.find('#edit,#delete').attr('data-id', id);
                details.modal('show');
            } else {
                alert("Event is undefined");
            }
        },
        eventDidMount: function(info) {
            // Do Something after events mounted
        },
        editable: true
    });

    calendar.render();

    // Form reset listener
    $('#schedule-form').on('reset', function() {
        $(this).find('input:hidden').val('');
        $(this).find('input:visible').first().focus();
    });

    // Edit Button
    $('#edit').click(function() {
        var id = $(this).attr('data-id');
        var app = $('#add_appointment');
        if (!!scheds[id]) {
            var form = $('#schedule-form');

            app.modal('show');
            console.log(String(scheds[id].start_date), String(scheds[id].start_date).replace(" ", "\\t"));
            form.find('[name="id"]').val(id);
            form.find('[name="appointment_customer_id"]').val(scheds[id].appointment_customer_id);
            form.find('[name="appointment_customer_name"]').val(scheds[id].appointment_customer_name);
            form.find('[name="appointment_specialist_name"]').val(scheds[id].appointment_specialist_name);
            form.find('[name="appointment_service_name"]').val(scheds[id].appointment_service_name);
            form.find('[name="appointment_date"]').val(scheds[id].appointment_date);
            form.find('[name="appointment_comment"]').val(scheds[id].appointment_comment);
            form.find('[name="start_datetime"]').val(String(scheds[id].start_date).replace(" ", "T"));
            form.find('[name="end_datetime"]').val(String(scheds[id].end_date).replace(" ", "T"));
            $('#event-details-modal').modal('hide');
            form.find('[name="appointment_customer_id"]').focus();
        } else {
            alert("Event is undefined");
        }
    });

    // Delete Button / Deleting an Event
    $('#delete').click(function() {
        var id = $(this).attr('data-id');

        if (!!scheds[id]) {
            var _conf = confirm("Are you sure to delete this scheduled event?");
            if (_conf === true) {
                location.href = "./delete_schedule.php?id=" + id;
            }
        } else {
            alert("Event is undefined");
        }
    });
});