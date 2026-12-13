window.LoginView = Backbone.View.extend({
  tagName : 'div',
  className: 'login',
  initialize: function() {
    this.template = _.template(tpl.get('login'));
  },

  render : function() {
    $(this.el).empty();
    $(this.el).html(this.template());
    return this.el;
  },

  events : {
    'click .login' : 'userLogin'
  },

  //Send the username and password to the server, which checks them against the hashed
  //password in the database and remembers the login in its session.
  userLogin : function(e) {
    e.preventDefault();
    $.ajax({
      url : 'api/login/',
      type : 'POST',
      contentType : 'application/json',
      data : JSON.stringify({
        'username' : $('input#username').val(),
        'password' : $('input#password').val()
      })
    }).done(function(data) {
      app.user = data.username;
      app.navigate('', true);
    }).fail(function(xhr) {
      alert((xhr.responseJSON && xhr.responseJSON.error) || 'Username and Password are incorrect');
    });
  }
});
