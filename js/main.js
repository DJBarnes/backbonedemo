Backbone.View.prototype.close = function() {
  console.log('Closing view ' + this);
  if (this.beforeClose) {
    this.beforeClose();
  }
  this.remove();
  this.unbind();
}
var AppRouter = Backbone.Router.extend({
  initialize : function() {
  },

  routes : {
    "" : "list",
    "items/:id" : "itemDetails",
    "login" : "login"
  },

  list : function() {
    this.authenticated(function() {
      if (app.detailView) {
        $('#detailView').slideToggle(500, function() {
          app.detailView.close();
          app.detailView = null;
        });
      } else {
        app.showHeader();
        app.getData(function() {
          $('#content').empty();
          app.showView('#content', new ItemListView({
            model : app.itemCollection
          }));
        });
      }
    });
  },

  itemDetails : function(id) {
    this.authenticated(function() {
      app.showHeader();
      app.getData(function() {
        if (!(app.currentView instanceof ItemListView)) {
          app.showView('#content', new ItemListView({
            model : app.itemCollection
          }));
        }
        var item = app.itemCollection.get(id);
        app.toggleView(('#itemrow' + id), new ItemDetailsView({
          model : item
        }));
      });
    });
  },

  login : function() {
    this.showHeader();
    $('#content').empty();
    this.showView('#content', new LoginView());
  },

  //Ask the server whether we're logged in (once), and show the login form if not.
  authenticated : function(callback) {
    if (app.user) {
      callback.call();
      return;
    }
    $.getJSON('api/session/').done(function(data) {
      if (data.loggedIn) {
        app.user = data.username;
        callback.call();
      } else {
        app.navigate('login', true);
      }
    });
  },

  logout : function() {
    $.ajax({url : 'api/logout/', type : 'POST'}).always(function() {
      app.user = null;
      app.itemCollection = null;
      app.detailView = null;
      app.navigate('login', true);
    });
  },

  toggleView : function(selector, view) {
    self = this;
    if (app.detailView) {
      $('#detailView').slideToggle(500, function() {
        app.detailView.close();
        $(selector).after(view.render());
        $('#detailView').slideToggle(500);
        app.detailView = view;
      });
    } else {
      $(selector).after(view.render());
      $('#detailView').slideToggle(500);
      app.detailView = view;
    }
  },

  showView : function(selector, view) {
    if (this.currentView) {
      this.currentView.close();
    }
    $(selector).append(view.render());
    this.currentView = view;
    return view;
  },

  showHeader : function() {
    if (!this.headerView) {
      this.headerView = new HeaderView({});
      this.headerView.render();
      this.footerView = new FooterView({});
      this.footerView.render();
    }
  },

  getData : function(callback) {
    if (!this.itemCollection) {
      this.itemCollection = new ItemCollection();
      var itemSelf = this;
      this.itemCollection.fetch({
        success : function() {
          if (callback)
            callback.call(callback);
        }
      });
    } else {
      callback.call(callback);
    }
  }
});

//If the server says the login has run out, go back to the login form.
$(document).ajaxError(function(event, xhr) {
  if (xhr.status === 401 && window.app) {
    app.user = null;
    app.navigate('login', true);
  }
});

tpl.loadTemplates(['pageHeader', 'pageFooter', 'itemListItem', 'itemDetails', 'login'], function() {
  window.app = new AppRouter();
  Backbone.history.start();
});
