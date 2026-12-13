window.Item = Backbone.Model.extend({
  defaults : {
    'id' : null,
    'name' : '',
    'quantity' : '0',
    'description' : ''
  },

  urlRoot : 'api/items/',

  initialize : function() {
    //Show the server's reason when a save fails
    this.on("error", function(model, xhr) {
      alert((xhr.responseJSON && xhr.responseJSON.error) || 'The item could not be saved.');
    })
  }
  
});

window.ItemCollection = Backbone.Collection.extend({
  model : Item,
  url : 'api/items/',
});